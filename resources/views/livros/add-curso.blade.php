@extends('layouts.app')

@section('title', 'Adicionar Curso · SENAI')
@section('page-title') ➕ Adicionar Curso @endsection

@section('content')
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('cursos.store') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Nome do Curso *</label>
            <input type="text" name="curso" value="{{ old('curso') }}" class="form-control {{ $errors->has('curso') ? 'is-invalid' : '' }}" placeholder="Ex: Administração" />
            @error('curso') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:12px;">
            <button type="submit" class="btn btn-red">Adicionar</button>
            <a href="{{ route('livros.create') }}" class="btn btn-gray">Voltar</a>
        </div>
    </form>
</div>
@endsection

