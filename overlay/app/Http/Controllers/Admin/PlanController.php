<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index()
    {
        return $this->edit(new Plan);
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans', ['editing' => $plan, 'plans' => Plan::orderBy('price')->get()]);
    }

    public function store(Request $request)
    {
        Plan::create($this->data($request, new Plan));

        return back()->with('status', 'Đã thêm gói.');
    }

    public function update(Request $request, Plan $plan)
    {
        $plan->update($this->data($request, $plan));

        return redirect()->route('admin.plans.index')->with('status', 'Đã lưu.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();

        return redirect()->route('admin.plans.index')->with('status', 'Đã xóa gói.');
    }

    private function data(Request $request, Plan $plan): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('plans')->ignore($plan->id)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'features' => ['required', 'string', 'max:1500'],
        ]);

        // Mỗi dòng là một quyền lợi
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $data['features']))));
        $request->validate(['features' => [fn ($attr, $value, $fail) => count($lines) > 10 || collect($lines)->contains(fn ($l) => mb_strlen($l) > 100)
            ? $fail('Tối đa 10 dòng, mỗi dòng không quá 100 ký tự.') : null]]);

        return ['name' => $data['name'], 'price' => $data['price'], 'features' => $lines];
    }
}
