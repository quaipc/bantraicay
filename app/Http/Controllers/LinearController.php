<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LinearController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->query('mode', 'solve');

        return view('ptbn1', compact('mode'));
    }

    public function solve(Request $request)
    {

        $action = $request->input('action', 'solve');


        $rules = [
            'a' => 'required|numeric',
            'b' => 'required|numeric',
        ];

        if ($action === 'calculate') {
            $rules['operation'] = 'required|in:add,subtract,multiply,divide';
        }

        $messages = [
            'a.required'   => 'Hệ số a bắt buộc.',
            'a.numeric'    => 'Hệ số a phải là một số.',
            'b.required'   => 'Hệ số b bắt buộc.',
            'b.numeric'    => 'Hệ số b phải là một số.',
            'operation.required' => 'Bạn phải chọn phép tính.',
            'operation.in'  => 'Phép tính không hợp lệ.',
        ];

        $data = $request->validate($rules, $messages);

        $a = $data['a'];
        $b = $data['b'];
        $operation = $data['operation'] ?? null;
        $result = null;

        $oddNote = '';
        if (is_numeric($a) && is_numeric($b)) {
            if (intval($a) == $a && intval($b) == $b &&
                $a % 2 != 0 && $b % 2 != 0) {
                $oddNote = ' (cả hai là số lẻ)';
            }
        }

        if ($action === 'calculate') {
            switch ($operation) {
                case 'add':
                    $resultValue = $a + $b;
                    $formatted = number_format($resultValue, 2);
                    $result = "Kết quả: {$a} + {$b} = {$formatted}" . $oddNote;
                    break;
                case 'subtract':
                    $resultValue = $a - $b;
                    $formatted = number_format($resultValue, 2);
                    $result = "Kết quả: {$a} - {$b} = {$formatted}" . $oddNote;
                    break;
                case 'multiply':
                    $resultValue = $a * $b;
                    $formatted = number_format($resultValue, 2);
                    $result = "Kết quả: {$a} × {$b} = {$formatted}" . $oddNote;
                    break;
                case 'divide':
                    if ($b == 0) {
                        $result = 'Không thể chia cho 0';
                    } else {
                        $resultValue = $a / $b;
                        $formatted = number_format($resultValue, 2);
                        $result = "Kết quả: {$a} ÷ {$b} = {$formatted}" . $oddNote;
                    }
                    break;
            }
        } else {
            if ($a == 0) {
                if ($b == 0) {
                    $result = 'Phương trình có vô số nghiệm';
                } else {
                    $result = 'Phương trình vô nghiệm';
                }
            } else {
                $x = -$b / $a;
                $formattedX = number_format($x, 2);
                $result = 'Nghiệm: x = ' . $formattedX . $oddNote;
            }
        }
        return view('ptbn1', compact('result', 'a', 'b', 'action', 'operation'));    }
}
