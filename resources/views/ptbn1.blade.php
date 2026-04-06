<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giải phương trình bậc nhất</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        @php
            $mode = old('action', $action ?? $mode ?? 'solve');
        @endphp

        <h1 class="mb-3">Chọn chức năng</h1>

        <div class="btn-group mb-4" role="group" aria-label="Chọn chức năng">
            <button type="button" id="modeSolve" class="btn btn-outline-primary {{ $mode === 'solve' ? 'active' : '' }}" onclick="setMode('solve')">
                Giải phương trình bậc nhất
            </button>
            <button type="button" id="modeCalc" class="btn btn-outline-primary {{ $mode === 'calculate' ? 'active' : '' }}" onclick="setMode('calculate')">
                Bảng tính
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 id="formTitle" class="card-title">{{ $mode === 'calculate' ? 'Bảng tính' : 'Giải phương trình bậc nhất ax + b = 0' }}</h2>

                <form action="{{ url('/ptbn1') }}" method="POST" class="mt-3" id="mainForm">
                    @csrf
                    <input type="hidden" name="action" id="actionInput" value="{{ $mode }}">

                    <div class="form-group">
                        <label for="a">Hệ số a</label>
                        <input type="number" name="a" id="a" class="form-control" step="any" value="{{ old('a', isset($a) ? $a : '') }}" autofocus>
                        @error('a')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <div class="form-group">
                        <label for="b">Hệ số b</label>
                        <input type="number" name="b" id="b" class="form-control" step="any" value="{{ old('b', isset($b) ? $b : '') }}">
                        @error('b')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>

                    <fieldset class="form-group mt-4" id="operationSection" style="display: {{ $mode === 'calculate' ? 'block' : 'none' }};">
                        <legend>Phép tính</legend>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="operation" id="op_add" value="add" {{ old('operation', $operation ?? '') == 'add' ? 'checked' : '' }}>
                            <label class="form-check-label" for="op_add">Cộng</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="operation" id="op_subtract" value="subtract" {{ old('operation', $operation ?? '') == 'subtract' ? 'checked' : '' }}>
                            <label class="form-check-label" for="op_subtract">Trừ</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="operation" id="op_multiply" value="multiply" {{ old('operation', $operation ?? '') == 'multiply' ? 'checked' : '' }}>
                            <label class="form-check-label" for="op_multiply">Nhân</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="operation" id="op_divide" value="divide" {{ old('operation', $operation ?? '') == 'divide' ? 'checked' : '' }}>
                            <label class="form-check-label" for="op_divide">Chia</label>
                        </div>
                        @error('operation')<small class="text-danger">{{ $message }}</small>@enderror
                    </fieldset>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" class="btn btn-primary" id="submitButton">{{ $mode === 'calculate' ? 'Tính' : 'Giải' }}</button>
                        <button type="button" id="resetBtn" class="btn btn-light" onclick="window.location='{{ url('/ptbn1') }}'">Reset</button>
                        <button type="button" class="btn btn-light" onclick="clearForm()">Xóa</button>
                    </div>
                </form>

                @if(isset($result))
                    <div class="alert alert-info mt-4">
                        {{ $result }}
                    </div>
                @endif
            </div>
        </div>

        <script>
            function setMode(mode) {
                document.getElementById('actionInput').value = mode;
                document.getElementById('formTitle').textContent = (mode === 'calculate')
                    ? 'Bảng tính'
                    : 'Giải phương trình bậc nhất ax + b = 0';
                document.getElementById('operationSection').style.display = (mode === 'calculate') ? 'block' : 'none';
                document.getElementById('submitButton').textContent = (mode === 'calculate') ? 'Tính' : 'Giải';

                document.getElementById('modeSolve').classList.toggle('active', mode === 'solve');
                document.getElementById('modeCalc').classList.toggle('active', mode === 'calculate');

                // when switching to solve mode, clear operation selection
                if (mode !== 'calculate') {
                    const ops = document.querySelectorAll('input[name="operation"]');
                    ops.forEach(op => op.checked = false);
                }
            }

            function clearForm() {
                document.getElementById('a').value = "";
                document.getElementById('b').value = "";
                if (document.getElementById('op_add')) {
                    document.getElementById('op_add').checked = false;
                }
                document.getElementById('a').focus();
            }
        </script>
    </div>
    </div>
</body>
</html>