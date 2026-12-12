@extends('workspace.layout')
@section('title',$data['title'] ?? $record->label ?? 'New item')
@section('content')
@php($base = url('/admin/site-images'))
<a class="back-link" href="{{ $base.'?collection='.$collection }}">← Back to Content workspace</a>

<div id="editor" data-kind="{{ $kind }}" data-id="{{ $id }}" data-collection="{{ $collection }}" data-base="{{ $base }}" data-storage="{{ asset('storage') }}" data-revision="{{ (int)$record->revision }}" data-slot="{{ $record->slot }}" data-slug="{{ $record->slug }}" data-fixed="{{ (int)($record->slug === 'sibocfest-2026') }}">
    <header class="toolbar editor-head">
        <div>
            <h1>{{ $data['title'] ?? $record->label ?? 'New '.$kind }}</h1>
            <p class="muted url-pill" id="url-display"></p>
        </div>
        <div class="actions">
            <button type="button" id="save-draft">Save draft</button>
            <button type="button" id="publish" class="primary">Publish</button>
        </div>
    </header>

    <p class="feedback" role="status">{{ $record->draft !== null ? 'Editing saved draft' : '' }}</p>

    <div class="editor-grid">
        <div>
            <nav class="subnav" aria-label="Editor views">
                <button type="button" data-tab="listing" aria-pressed="true">{{ match($kind){'image'=>'Image','page'=>'Page & SEO',default=>'Listing card'} }}</button>
                @if(!in_array($kind,['image','page'],true))
                    <button type="button" data-tab="detail">Detail page</button>
                @endif
            </nav>
            <section id="listing" class="panel"></section>
            <section id="detail" class="panel" hidden>
                <div id="sections"></div>
                <button type="button" id="add-section">Add section</button>
            </section>
        </div>

        <aside class="preview">
            <div class="toolbar">
                <h2>Page preview</h2>
                <select id="width" aria-label="Preview width">
                    <option value="desktop">Desktop</option>
                    <option value="mobile">Mobile</option>
                </select>
            </div>
            <p class="muted" id="preview-state">Save a draft to preview your changes.</p>
            <div class="viewport">
                <iframe title="Saved page preview" sandbox="allow-same-origin"></iframe>
            </div>
            <a id="open-preview" class="ext-link" target="_blank" rel="noopener" hidden>Open saved preview ↗</a>
        </aside>
    </div>

    <dialog id="templates">
        <div class="toolbar">
            <h2>Choose a section</h2>
            <button type="button" data-close>Close</button>
        </div>
        <div id="template-grid"></div>
    </dialog>
</div>
<script>window.workspaceData = {{ Illuminate\Support\Js::from($data) }};</script>
@endsection
