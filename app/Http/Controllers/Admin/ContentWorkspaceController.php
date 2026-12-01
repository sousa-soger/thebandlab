<?php

namespace App\Http\Controllers\Admin;

use App\Models\EditorialItem;
use App\Models\ShopProduct;
use App\Models\SiteImage;
use App\Models\SitePage;
use App\Support\ResponsiveImage;
use App\Support\WorkspaceContent as Content;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContentWorkspaceController
{
    public function index(Request $request)
    {
        $collection = $request->query('collection', 'gallery');
        $rows = Content::collection($collection);
        $order = DB::table('workspace_orders')->where('collection', $collection)->first();
        $rows = Content::ordered($rows, json_decode($order->ids ?? '[]', true));
        $existing = in_array($collection, ['gallery','upcoming','past'])
            ? EditorialItem::orderBy('title')->get()->map(Content::working(...))->whereNotIn('id', $rows->pluck('id')) : collect();

        return view('workspace.index', compact('collection','rows','existing','order'));
    }

    public function edit(Request $request, string $kind, string $id)
    {
        $model = Content::model($kind);
        $collection = $request->query('collection', match ($kind) {
            'product' => 'shop', 'image' => 'images', 'page' => 'pages', default => 'gallery',
        });
        abort_unless(in_array($collection, Content::COLLECTIONS, true), 404);
        abort_if(in_array($kind, ['image', 'page'], true) && $id === 'new', 404);
        $record = $id === 'new' ? new $model : $model::findOrFail($id);
        $working = Content::working($record);
        $data = $working->only($working->getFillable());
        if ($working instanceof EditorialItem) {
            $data['sections'] = $working->detailSections();
        }
        abort_if($kind === 'image' && str_starts_with($record->slot, 'shop-'),404);
        if (!$record->exists || $request->boolean('place')) {
            if ($collection === 'gallery') $data['gallery'] = true;
            if (in_array($collection, ['upcoming','past'])) $data['listing'] = $collection;
        }
        if (!$record->exists) {
            $data['template'] = 'concert';
            $data['position'] = Content::collection($collection)->max('position') + 1;
            $data['gallery_position'] = Content::collection('gallery')->max('gallery_position') + 1;
        }
        return view('workspace.edit', compact('record','data','collection','kind','id'));
    }

    public function upload(Request $request)
    {
        $request->validate(['photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:8192']);
        $file = $request->file('photo');
        $base = Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image', 80, '');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $base.'-'.substr(Str::uuid()->toString(), 0, 6).'.'.$ext;
        $path = $file->storeAs('editorial/workspace', $filename, 'local');
        abort_unless($path, 500);
        return response()->json(['path' => $path, 'url' => route('filament.admin.workspace.media', basename($path))]);
    }

    public function media(string $file)
    {
        $path = 'editorial/workspace/'.$file;
        $disk = Storage::disk('local')->exists($path) ? Storage::disk('local') : Storage::disk('public');
        abort_unless($disk->exists($path),404);
        return response()->file($disk->path($path), ['Cache-Control'=>'private, no-store']);
    }

    private function publishImages(array $payload): void
    {
        array_walk_recursive($payload, function ($path, $key) {
            if (! in_array($key, ['image', 'og_image'], true) || ! is_string($path) || ! str_starts_with($path, 'editorial/workspace/')) return;
            $public = Storage::disk('public');
            if ($public->exists($path)) {
                ResponsiveImage::generateVariants('public', $path);
                return;
            }
            $source = Storage::disk('local')->readStream($path);
            if (!is_resource($source)) throw ValidationException::withMessages(['image'=>'Upload the missing photo again.']);
            try {
                abort_unless($public->put($path,$source,'public'),500,'Unable to publish photo.');
            } finally {
                if (is_resource($source)) fclose($source);
            }
            ResponsiveImage::generateVariants('public', $path);
        });
    }

    public function save(Request $request, string $kind, string $id)
    {
        $model = Content::model($kind);
        $request->validate(['revision' => 'required|integer|min:0','action' => 'required|in:draft,publish']);
        $publish = $request->input('action') === 'publish';
        $record = DB::transaction(function () use ($kind,$id,$model,$request,$publish) {
            // Serialize slug reservations, historical aliases and collection publication.
            if (! in_array($kind, ['image', 'page'], true)) DB::table('workspace_orders')->where('collection', $kind === 'product' ? 'shop' : 'gallery')->lockForUpdate()->first();
            abort_if(in_array($kind, ['image', 'page'], true) && $id === 'new', 404);
            $record = $id === 'new' ? new $model : $model::lockForUpdate()->findOrFail($id);
            abort_if((int)$record->revision !== $request->integer('revision'), 409, 'Another editor saved this item. Reload before editing.');
            abort_if($kind === 'image' && str_starts_with($record->slot, 'shop-'),404);
            $payload = $this->validated($request, $kind, $record);
            if (!$record->exists) {
                $record->title = $payload['title'];
                $record->slug = 'draft-'.Str::uuid();
                $record->published = false;
            }
            if ($publish) {
                if (! in_array($kind, ['image', 'page'], true) && $record->published && $record->slug !== $payload['slug']) {
                    DB::table('content_aliases')->insert(['kind'=>$kind,'slug'=>$record->slug,'record_id'=>$record->id]);
                }
                $this->publishImages($payload);
                $record->fill($payload);
                $record->published = true;
                $record->draft = null;
            } else {
                $record->draft = $payload;
            }
            $record->revision = (int)$record->revision + 1;
            $record->save();
            return $record;
        }, 3);
        return response()->json(['id'=>$record->id,'revision'=>$record->revision,'published'=>$record->published,'draft'=>$record->draft !== null]);
    }

    private function validated(Request $request, string $kind, Model $record): array
    {
        $image = ['nullable','string','max:255','regex:~^(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_.-]+\.(?:jpe?g|png|webp|gif|avif)$~i'];
        $short = 'nullable|string|max:255';
        $urlRule = ['nullable','string','max:2000','regex:~^(?:https?://[^\s\\\\]+|/(?!/)[^\s\\\\]*|#[\w-]+)$~i'];
        if ($kind === 'image') return $request->validate(['image'=>$image,'alt'=>$short]);
        if ($kind === 'page') {
            return $request->validate([
                'title' => 'required|string|max:255',
                'meta_title' => $short,
                'meta_description' => 'nullable|string|max:300',
                'og_image' => $image,
                'content' => 'present|array',
            ]);
        }
        $performance = $kind === 'performance';
        $rules = [
            'title'=>'required|string|max:255','slug'=>['required','max:200','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique($record->getTable(), 'slug')->ignore($record->id)],
            'description'=>'nullable|string|max:50000','subtitle'=>$short,'image'=>$image,
            'category'=>$kind === 'performance' ? ['nullable', Rule::in(['', 'Production', 'Community', 'Client events', 'Festival', 'Exchange'])] : $short,
            'position'=>'required|integer|between:0,1000000',
            'sections'=>'present|array|max:'.($performance ? 101 : 100),
            'sections.*'=>'array:type,layout,heading,subtitle,body,image,caption,alt,photos,facts,links,copy'.($performance ? ',price_mode' : ''),
            'sections.*.type'=>'required|in:original,hero,story,facts,programme,photo,gallery,links'.($performance ? ',ticket-bar' : ''),
            'sections.*.heading'=>'required|string|max:255','sections.*.subtitle'=>$short,
            'sections.*.body'=>'nullable|string|max:50000','sections.*.image'=>$image,
            'sections.*.alt'=>$short,'sections.*.caption'=>$short,
            'sections.*.layout'=>['sometimes','regex:/^(acg-concert-[0-5]|sibocfest-[0-4])$/'],
            'sections.*.copy'=>'sometimes|array|max:100','sections.*.copy.*'=>'array:text',
            'sections.*.copy.*.text'=>'nullable|string|max:50000',
            'sections.*.photos'=>'sometimes|array|max:100','sections.*.photos.*'=>'array:image,caption,alt',
            'sections.*.photos.*.image'=>['required',...$image],'sections.*.photos.*.alt'=>$short,'sections.*.photos.*.caption'=>$short,
            'sections.*.facts'=>'sometimes|array|max:100','sections.*.facts.*'=>'array:label,value',
            'sections.*.facts.*.label'=>'required|string|max:255','sections.*.facts.*.value'=>'required|string|max:3000',
            'sections.*.links'=>'sometimes|array|max:30','sections.*.links.*'=>'array:label,url',
            'sections.*.links.*.label'=>'required|string|max:255',
            'sections.*.links.*.url'=>['required','string','max:2000','regex:~^(?:https?://[^\s\\\\]+|/(?!/)[^\s\\\\]*|#[\w-]+)$~i'],
        ];
        $rules += $kind === 'product' ? [
            'price_cents'=>'required|integer|between:0,999999999','sizes'=>'array|max:40',
            'sizes.*'=>'required|string|max:40|distinct:ignore_case','badge'=>$short,'alt'=>$short,
        ] : [
            'sections.*.price_mode'=>'exclude_unless:sections.*.type,ticket-bar|required|in:single,categories,none',
            'ticket_offers'=>'nullable|array|max:100',
            'ticket_offers.*'=>'array:name,price,url,availability',
            'ticket_offers.*.name'=>'required|string|max:255',
            'ticket_offers.*.price'=>['required','regex:/\A[0-9]{1,9}(?:\.[0-9]{1,2})?\z/'],
            'ticket_offers.*.url'=>$urlRule,
            'ticket_offers.*.availability'=>'nullable|string|max:40|alpha:ascii',
            'gallery'=>'required|boolean','gallery_position'=>'required|integer|between:0,1000000',
            'listing'=>'nullable|in:upcoming,past','sub_description'=>'nullable|string|max:50000',
            'price'=>$short,'template'=>'required|in:concert,festival',
            'image_alt'=>$short,
            'primary_cta_label'=>$short,'primary_cta_url'=>$urlRule,
            'secondary_cta_label'=>$short,'secondary_cta_url'=>$urlRule,
            'custom_url'=>$urlRule,'notice'=>$short,
            'meta_title'=>$short,'meta_description'=>'nullable|string|max:300',
            'start_date'=>'nullable|string|max:40','end_date'=>'nullable|string|max:40','door_time'=>'nullable|string|max:40',
            'venue_name'=>$short,'venue_address'=>'nullable|string|max:500',
            'organizer_name'=>$short,'organizer_url'=>['nullable','string','max:2000','regex:~^https?://[^\s\\\\]+$~i'],
            'is_accessible_for_free'=>'nullable|boolean',
            'schema_type'=>'nullable|in:MusicEvent,TheaterEvent',
        ];
        $data = $request->validate($rules);
        if ($performance) {
            $ticketBars = array_filter($data['sections'], fn (array $section) => $section['type'] === 'ticket-bar');
            if (count($ticketBars) > 1 || count($data['sections']) - count($ticketBars) > 100) {
                throw ValidationException::withMessages(['sections'=>'Use up to 100 sections and one ticket bar.']);
            }
            $ticketBar = reset($ticketBars);
            $offers = array_key_exists('ticket_offers', $data) ? $data['ticket_offers'] : $record->ticket_offers;
            if (($ticketBar['price_mode'] ?? null) === 'categories' && empty($offers)) {
                throw ValidationException::withMessages(['ticket_offers'=>'Add a price category or choose another price display.']);
            }
        }
        $slug = $data['slug'];
        $festival = $kind === 'performance' && $record->slug === 'sibocfest-2026';
        if (($festival && $slug !== $record->slug) ||
            (!$festival && $kind === 'performance' && in_array($slug, EditorialItem::RESERVED_PERFORMANCE_SLUGS,true)) ||
            DB::table('content_aliases')->where(compact('kind','slug'))->exists()) {
            throw ValidationException::withMessages(['slug'=>'This URL is reserved. Choose a different slug.']);
        }
        return $data;
    }

    public function preview(Request $request, string $kind, int $id)
    {
        $html = $this->previewPage($request,$kind,$id)->render();
        $public = asset('storage/editorial/workspace').'/';
        $private = url('/admin/site-images/media').'/';
        return response(str_replace($public,$private,$html))->header('Cache-Control','private, no-store');
    }

    private function previewPage(Request $request, string $kind, int $id)
    {
        $record = Content::working(Content::model($kind)::findOrFail($id));
        $screen = 'item';
        $data = ['item'=>$record,'title'=>$record->title];
        if ($kind === 'page') {
            $request->attributes->set('previewPage', $record);
            if ($record->slug === 'home') return view('site.home');
            return view('site.editorial.layout', ['screen' => $record->slug, 'title' => $record->title]);
        }
        if ($kind === 'image') {
            $images = SiteImage::whereNotNull('image')->get()->keyBy('slot')->put($record->slot,$record);
            $request->attributes->set('previewImages',$images);
            $page = strtolower(trim(explode('·',$record->label)[0]));
            if ($page === 'home') return view('site.home');
            if (in_array($page,['acg-concert','sibocfest'])) {
                // Locate the owner by its original section, including after a URL rename.
                $owner = EditorialItem::where('published',true)->get()->first(fn ($item) =>
                    collect($item->sections)->contains(fn ($section) => str_starts_with($section['layout'] ?? '', $page.'-')));
                abort_unless($owner,404);
                $data = ['item'=>$owner,'title'=>$owner->title];
            } else {
                abort_unless(in_array($page,['about','book-us','programmes','the-band-lab-japan','support-us']),404);
                $screen = $page;
                $data = ['title'=>$record->label];
            }
        }
        if ($kind === 'product') {
            $screen = 'product';
            $data = ['product'=>$record->storefront(),'title'=>$record->title,'cartCount'=>0];
        }
        if ($request->query('surface') === 'listing' && ! in_array($kind, ['image', 'page'], true)) {
            $collection = $kind === 'product' ? 'shop' : ($request->query('collection') === 'gallery' ? 'gallery' : ($record->listing ?? 'past'));
            $rows = Content::collection($collection,false)->keyBy('id')->put($id,$record);
            if ($collection === 'shop') $rows = $rows->sortBy('position');
            return Content::listingPreview($collection,$rows);
        }
        return view('site.editorial.layout', $data + compact('screen'));
    }

    public function order(Request $request, string $collection)
    {
        abort_unless(in_array($collection,['gallery','upcoming','past','shop']),404);
        $input = $request->validate(['ids'=>'present|array','ids.*'=>'integer|distinct','revision'=>'required|integer','action'=>'required|in:draft,publish']);
        return DB::transaction(function () use ($collection,$input) {
            $query = DB::table('workspace_orders')->where('collection',$collection);
            $order = $query->lockForUpdate()->first();
            abort_if($order->revision != $input['revision'],409,'Order changed. Reload the workspace.');
            $rows = Content::collection($collection,false)->keyBy('id');
            abort_unless($rows->keys()->sort()->values()->all() === collect($input['ids'])->map(fn ($id)=>(int)$id)->sort()->values()->all(),409,'Published membership changed. Reload the workspace.');
            $ids = $input['ids'];
            if ($input['action'] === 'publish') {
                $field = $collection === 'gallery' ? 'gallery_position' : 'position';
                foreach ($ids as $index => $id) {
                    $row = $rows[$id]->newQuery()->lockForUpdate()->findOrFail($id);
                    $row->$field = $index + 1;
                    if ($row->draft !== null) $row->draft = array_merge($row->draft, [$field=>$index+1]);
                    $row->revision++;
                    $row->save();
                }
                $ids = null;
            }
            $query->update(['ids'=>$ids === null ? null : json_encode($ids),'revision'=>$order->revision+1]);
            return response()->json(['revision'=>$order->revision+1]);
        },3);
    }

    public function orderPreview(string $collection)
    {
        $order = DB::table('workspace_orders')->where('collection',$collection)->firstOrFail();
        $rows = Content::ordered(Content::collection($collection,false),json_decode($order->ids ?? '[]',true));
        $field = $collection === 'gallery' ? 'gallery_position' : 'position';
        foreach ($rows as $index => $row) $row->$field = $index+1;
        return Content::listingPreview($collection,$rows);
    }
}
