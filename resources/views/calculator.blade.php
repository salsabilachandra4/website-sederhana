<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Laravel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h2 class="text-center mb-4 text-primary">Kalkulator Laravel 🔢</h2>

                        <form action="{{ route('calculate') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="num1" class="form-label">Angka Pertama</label>
                                <input type="number" step="any" name="num1" id="num1" class="form-control" value="{{ $num1 ?? '' }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="num2" class="form-label">Angka Kedua</label>
                                <input type="number" step="any" name="num2" id="num2" class="form-control" value="{{ $num2 ?? '' }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Operasi</label>
                                <select name="operation" class="form-select">
                                    <option value="add" {{ (isset($operation) && $operation=='add') ? 'selected' : '' }}>Tambah (+)</option>
                                    <option value="subtract" {{ (isset($operation) && $operation=='subtract') ? 'selected' : '' }}>Kurang (-)</option>
                                    <option value="multiply" {{ (isset($operation) && $operation=='multiply') ? 'selected' : '' }}>Kali (×)</option>
                                    <option value="divide" {{ (isset($operation) && $operation=='divide') ? 'selected' : '' }}>Bagi (÷)</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Hitung</button>
                            </div>
                        </form>

                        @if(isset($result))
                        <div class="alert alert-success mt-4 text-center">
                            <h5>Hasil: {{ $result }}</h5>
                        </div>
                        @endif
                    </div>
                </div>
                <p class="text-center mt-4 text-muted">punya gwe Salsa</p>
            </div>
        </div>
    </div>
</body>
</html>
