@extends('layouts.app')
@section('title', 'Violation types')
@section('content')
<div class="page-heading"><div><p class="eyebrow">SYSTEM SETTINGS</p><h1>Violation types</h1><p class="muted">Standard categories keep enforcement records consistent.</p></div></div>
<div class="two-col types-layout">
    <section class="panel">
        <div class="panel-head"><h2>Manage categories</h2></div>
        @foreach($types as $type)
            <form method="post" action="{{ route('types.update', $type) }}" class="type-row">
                @csrf
                @method('PUT')
                <label>Category name<input name="name" value="{{ $type->name }}" required></label>
                <label>Penalty (₱)<input type="number" name="default_penalty" value="{{ $type->default_penalty }}" min="0" step="0.01" required></label>
                <label>Status
                    <select name="is_active">
                        <option value="1" @selected($type->is_active)>Active</option>
                        <option value="0" @selected(!$type->is_active)>Inactive</option>
                    </select>
                </label>
                <button class="btn secondary" aria-label="Save {{ $type->name }}">Save</button>
            </form>
        @endforeach
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Add a category</h2></div>
        <p class="muted">Staff can adjust the default penalty when issuing a ticket.</p>
        <form method="post" action="{{ route('types.store') }}" class="form-stack">
            @csrf
            <label>Category name<input name="name" value="{{ old('name') }}" required placeholder="e.g. Blocking a loading bay"></label>
            <label>Default penalty (₱)<input type="number" name="default_penalty" value="{{ old('default_penalty', 0) }}" min="0" step="0.01" required></label>
            <button class="btn primary">Add category</button>
        </form>
    </section>
</div>
@endsection
