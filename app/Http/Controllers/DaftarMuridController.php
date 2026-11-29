<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DaftarMuridController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::query()
            ->where('status', Student::STATUS_ACTIVE)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })
            ->orderBy('id')
            ->get();

        $grouped = $students->groupBy(fn (Student $student): string => (string) $student->class);

        $classGroups = [];

        foreach (Student::CLASSES as $class) {
            $classGroups[] = [
                'name' => $class,
                'students' => $grouped->get($class, collect()),
            ];
        }

        foreach ($grouped as $class => $members) {
            if ($class === '' || in_array($class, Student::CLASSES, true)) {
                continue;
            }

            $classGroups[] = [
                'name' => $class,
                'students' => $members,
            ];
        }

        if ($grouped->has('')) {
            $classGroups[] = [
                'name' => null,
                'students' => $grouped->get(''),
            ];
        }

        if ($request->filled('search')) {
            $classGroups = array_values(array_filter(
                $classGroups,
                fn (array $group): bool => $group['students']->isNotEmpty()
            ));
        }

        return view('murid', [
            'classGroups' => $classGroups,
            'total' => $students->count(),
        ]);
    }
}
