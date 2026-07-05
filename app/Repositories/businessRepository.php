<?php

namespace App\Repositories;

use App\Models\Business;

class BusinessRepository
{
    protected Business $businessModel;

    public function __construct(Business $businessModel)
    {
        $this->businessModel = $businessModel;
    }

    public function create(array $data)
    {
        return $this->businessModel->create($data);
    }

    public function getAll($limit = 10, $search = null)
    {
        $query = $this->businessModel->limit($limit);
        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('owner_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%");
        }
        return $query->get();
    }

    public function find($id)
    {
        return $this->businessModel->find($id);
    }

    public function update(Business $business, array $data)
    {
        $business->update($data);
        return $business;
    }

    public function delete(Business $business)
    {
        return $business->delete();
    }
}