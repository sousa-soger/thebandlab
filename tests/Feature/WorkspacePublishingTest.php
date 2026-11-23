<?php

namespace Tests\Feature;

use App\Models\EditorialItem;
use App\Models\ShopProduct;
use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspacePublishingTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;
    private string $base = '/admin/site-images';

    private function signIn(): void
    {
        $admin = User::firstOrFail();
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
        $this->actingAs($admin)->withoutVite();
    }

    public function test_product_drafts_aliases_and_cart_use_one_published_catalogue(): void
    {
        $this->signIn();
        $this->assertSame(9, ShopProduct::count());
        $this->get($this->base.'?collection=shop')->assertOk()->assertSee('Wordmark Cap');
        $payload = ['action'=>'draft','revision'=>0,'title'=>'Gala pin','slug'=>'gala-pin','position'=>1,
            'price_cents'=>1350,'sizes'=>['One size'],'category'=>'Concert merch','sections'=>[
                ['type'=>'links','heading'=>'The ensemble','links'=>[['label'=>'Meet the players','url'=>'/programmes']]],
                ['type'=>'gallery','heading'=>'Photos','photos'=>[['image'=>'editorial/items/front.jpg','alt'=>'Front','caption'=>'Gold finish']]],
            ]];
        $id = $this->postJson($this->base.'/product/new/save',$payload)->assertOk()->json('id');
        $path = $this->base.'/product/'.$id;
        $this->get('/shop')->assertDontSee('Gala pin');
        $this->get('/shop/products/gala-pin')->assertNotFound();
        $this->get($path.'/preview')->assertSee('Gold finish')->assertSee('RM13.50');
        $payload['action']='publish';
        $payload['revision']=1;
        $this->postJson($path.'/save',$payload)->assertOk();
        $this->get('/shop')->assertSee('Gala pin');
        $this->post('/shop/products/gala-pin',['size'=>'One size','quantity'=>2])->assertRedirect();
        $payload['slug']='gold-gala-pin';
        $payload['revision']=2;
        $this->postJson($path.'/save',$payload)->assertOk();
        $this->get('/shop/products/gala-pin')->assertStatus(301)->assertRedirect('/shop/products/gold-gala-pin');
        $this->get('/shop/cart')->assertSee('gold-gala-pin')->assertSee('RM27.00');
        $this->get('/shop/checkout')->assertOk()->assertSee('RM27.00');
        $this->withSession(['editorial_cart'=>['gala-pin-one size'=>['slug'=>'gala-pin','size'=>'One size','quantity'=>2]]]);
        $this->get('/shop/cart')->assertSee('gold-gala-pin')->assertSee('RM27.00');
        $this->assertSame($id, array_values(session('editorial_cart'))[0]['id']);
    }

    public function test_existing_performance_placement_and_collection_order_are_drafted_separately(): void
    {
        $this->signIn();
        $item = EditorialItem::where('slug','acg-concert')->firstOrFail();
        $item->update(['gallery'=>false]);
        $this->get($this->base)->assertSee('Add existing performance');
        $path=$this->base.'/performance/'.$item->id;
        $this->get($path.'/edit?collection=gallery&place=1')->assertOk();
        $payload=$item->only($item->getFillable());
        $payload['gallery']=true;
        $payload['action']='draft';
        $payload['revision']=0;
        $this->postJson($path.'/save',$payload)->assertOk();
        $this->assertFalse($item->fresh()->gallery);
        $payload['action']='publish';
        $payload['revision']=1;
        $this->postJson($path.'/save',$payload)->assertOk();
        $this->assertTrue($item->fresh()->gallery);
        $this->get('/performances/acg-concert')->assertSee('Borneo’s largest');
        $ordered=EditorialItem::where('gallery',true)->orderBy('gallery_position')->pluck('id')->reverse()->values()->all();
        $url=$this->base.'/order/gallery';
        $order=['ids'=>$ordered,'action'=>'draft','revision'=>0];
        $this->postJson($url,$order)->assertOk();
        $this->get($url.'/preview')->assertOk();
        $this->assertNotEquals(1,EditorialItem::findOrFail($ordered[0])->gallery_position);
        $order['revision']=1;
        $order['action']='publish';
        $this->postJson($url,$order)->assertOk();
        $this->assertEquals(1,EditorialItem::findOrFail($ordered[0])->gallery_position);
    }

    public function test_preview_and_mutation_require_panel_access(): void
    {
        $this->get($this->base.'/performance/1/preview')->assertRedirect('/admin/login');
        $this->postJson($this->base.'/product/new/save',[])->assertUnauthorized();
        $this->assertSame(9, ShopProduct::count());
    }
}
