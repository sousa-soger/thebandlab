@extends('workspace.layout')
@section('content')
@php
    $names = ['gallery'=>'Home Gallery','upcoming'=>'Upcoming','past'=>'Past concerts','shop'=>'Shop','images'=>'Site Images','pages'=>'Pages'];
    $kind = match($collection) {'shop'=>'product','images'=>'image','pages'=>'page',default=>'performance'};
    $edit = fn ($id) => route('filament.admin.workspace.edit',['kind'=>$kind,'id'=>$id,'collection'=>$collection]);
@endphp
<h1>Content workspace</h1>
<nav class="destinations" aria-label="Content areas">
@foreach(['gallery'=>'Home Gallery','upcoming'=>'Concerts','shop'=>'Shop','images'=>'Site Images','pages'=>'Pages'] as $key=>$name)
<a href="?collection={{ $key }}" @if($collection === $key || ($key==='upcoming' && $collection==='past')) aria-current="page" @endif>{{ $name }}</a>
@endforeach
</nav>
@if(in_array($collection,['past','upcoming']))
<nav class="subnav"><a href="?collection=upcoming" @if($collection==='upcoming') aria-current="page" @endif>Upcoming</a><a href="?collection=past" @if($collection==='past') aria-current="page" @endif>Past concerts</a></nav>
@endif
<header class="toolbar"><div><h2>{{ $names[$collection] }}</h2>
<a class="muted" href="{{ match($collection){'gallery'=>url('/#photo-gallery'),'shop'=>url('/shop'),'images'=>url('/'),'pages'=>url('/'),default=>url('/concerts')} }}" target="_blank" rel="noopener">View website ↗</a></div>
<div class="actions">@if($existing->count())<button type="button" data-open="existing">Add existing performance</button>@endif
@if(!in_array($kind, ['image', 'page'], true))<a class="primary" href="{{ $edit('new') }}">Create {{ $kind }}</a>@endif</div></header>
@if($existing->count())
<dialog id="existing"><div class="toolbar"><h2>Add existing performance</h2><button data-close>Close</button></div>
<label>Search performances<input type="search" data-search autofocus></label><div class="choices">@foreach($existing as $item)
<a href="{{ $edit($item->id).'&place=1' }}">{{ $item->title }} <small>/performances/{{ $item->slug }}</small></a>@endforeach</div></dialog>
@endif
@if($order)
<details class="order"><summary>Reorder published cards</summary>
<div data-order data-url="{{ route('filament.admin.workspace.order',$collection) }}" data-revision="{{ $order->revision }}">
<ol>@foreach(\App\Support\WorkspaceContent::ordered(\App\Support\WorkspaceContent::collection($collection,false),json_decode($order->ids ?? '[]',true)) as $entry)
<li data-id="{{ $entry->id }}"><span>{{ $entry->title }}</span><button aria-label="Move up" data-step="-1">↑</button><button aria-label="Move down" data-step="1">↓</button></li>
@endforeach</ol><div class="actions"><button data-order-action="draft">Save order draft</button>
<a target="_blank" rel="noopener" href="{{ route('filament.admin.workspace.orderPreview',$collection) }}">Preview saved order ↗</a><button data-order-action="publish">Publish order</button></div></div>
</details>@endif
<p class="feedback" role="status"></p>
@php($groups = $kind==='image' ? $rows->groupBy(fn ($r)=>trim(explode('·',$r->label)[0])) : collect([''=>$rows]))
@foreach($groups as $group=>$entries)
@if($group)<h3>{{ ucfirst($group) }}</h3>@endif
<div class="cards">
@forelse($entries as $row)
@php($image = $row->image ?? $row->og_image ?? null)
<a class="card" href="{{ $edit($row->id) }}">
<div class="thumb">@if($image)<img src="{{ str_starts_with($image, 'editorial/workspace/') ? route('filament.admin.workspace.media', basename($image)) : asset('storage/'.$image) }}" alt="" loading="lazy">@elseif(str_starts_with($row->slot ?? '', 'orbit-'))<img src="{{ asset('assets/v2/orbit-tile.png') }}" alt="">@elseif($kind === 'page')<span>{{ '/'.($row->slug === 'home' ? '' : $row->slug) }}</span>@else<span>Photo</span>@endif</div>
<div class="caption"><span>{{ $row->title ?? trim(\Illuminate\Support\Str::after($row->label,'·')) }}</span>
@if($row->draft !== null)<small>Draft</small>@elseif($kind==='product')<small>RM{{ number_format($row->price_cents/100,2) }}</small>@endif</div></a>
@empty<p>No items in this collection.</p>@endforelse</div>
@endforeach
@endsection
