<?php

namespace App\Http\Controllers;

class MedicineController extends Controller
{
    private function medicines()
    {
        return [
            [
                'id' => 1,
                'name' => 'Panadol',
                'company' => 'GSK',
                'price' => 20,
                'category' => 'مسكن'
            ],
            [
                'id' => 2,
                'name' => 'Vitamin C',
                'company' => 'Nature',
                'price' => 35,
                'category' => 'فيتامينات'
            ],
            [
                'id' => 3,
                'name' => 'Augmentin',
                'company' => 'GSK',
                'price' => 60,
                'category' => 'مضاد حيوي'
            ],
            [
                'id' => 4,
                'name' => 'Brufen',
                'company' => 'Abbott',
                'price' => 15,
                'category' => 'مسكن'
            ],
            [
                'id' => 5,
                'name' => 'Omega 3',
                'company' => 'Nature',
                'price' => 45,
                'category' => 'مكمل غذائي'
            ]
        ];
    }

    public function index()
    {
        $medicines = $this->medicines();

        return view('medicines.index', compact('medicines'));
    }

    public function show($id)
    {
        $medicines = $this->medicines();

        foreach ($medicines as $medicine) {
            if ($medicine['id'] == $id) {
                return view('medicines.show', compact('medicine'));
            }
        }

        abort(404);
    }
}
