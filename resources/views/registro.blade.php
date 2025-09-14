@extends('app.inicio')

@section('title')
    Registro
@endsection

@section('contenedor')
<style>
  body {
    background-color: #e6f0ff;
  }

  .card {
    border: 1px solid #b3d1ff;
    background-color: #f7fbff;
  }

  .card-body h3 {
    color: #0056b3;
  }

  .form-label {
    color: #004080;
    font-weight: bold;
  }

  .form-control {
    border: 1px solid #99c2ff;
  }

  .form-control:focus {
    border-color: #3399ff;
    box-shadow: 0 0 5px rgba(51, 153, 255, 0.5);
  }

  .btn-primary {
    background-color: #007bff;
    border-color: #007bff;
  }

  .btn-primary:hover {
    background-color: #0056b3;
    border-color: #004080;
  }

  .alert-success {
    background-color: #d1ecf1;
    color: #0c5460;
    border-color: #bee5eb;
  }

  .invalid-feedback {
    color: #cc0000;
  }
</style>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="text-center mb-4">Crear Usuario</h3>

          {{-- Mensaje de éxito --}}
          @if(session('mensaje'))
            <div class="alert alert-success text-center">
              {{ session('mensaje') }}
            </div>
          @endif

          {{-- Formulario --}}
          <form action="{{ route('hacer-registro') }}" method="POST">
            @csrf

            {{-- Nombre --}}
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre</label>
              <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}">
              @error('nombre')
                <div class="invalid-feedback text-center">{{ $message }}</div>
              @enderror
            </div>

            {{-- Correo --}}
            <div class="mb-3">
              <label for="correo" class="form-label">Correo</label>
              <input type="email" name="email" id="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo') }}">
              @error('correo')
                <div class="invalid-feedback text-center">{{ $message }}</div>
              @enderror
            </div>

            {{-- Contraseña --}}
            <div class="mb-3">
              <label for="password" class="form-label">Contraseña</label>
              <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
              @error('password')
                <div class="invalid-feedback text-center">{{ $message }}</div>
              @enderror
            </div>

            {{-- Confirmar contraseña --}}
            <div class="mb-3">
              <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
              <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>


            {{-- Botón --}}
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>

           
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
