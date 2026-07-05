<?php

namespace App\Services;

use App\Repositories\BusinessRepository;

class BusinessService
{
    protected BusinessRepository $businessRepository;

    public function __construct(BusinessRepository $businessRepository)
    {
        $this->businessRepository = $businessRepository;
    }

    public function createBusiness(array $data)
    {
        return $this->businessRepository->create($data);
    }

    public function getAllBusinesses($request)
    {
        $limit = $request->query('limit');
        $search = $request->query('search');
        return $this->businessRepository->getAll($limit, $search);
    }

    public function updateBusiness(array $data)
    {
        $business = $this->businessRepository->find($data['id']);
        if (!$business) {
            return json_encode(['message' => 'Business not found'], 404);
        }
        return $this->businessRepository->update($business, $data);
    }

    public function deleteBusiness($id)
    {
        $business = $this->businessRepository->find($id);
        if (!$business) {
            return json_encode(['message' => 'Business not found'], 404);
        }
        $this->businessRepository->delete($business);
        return json_encode(['message' => 'Business deleted successfully'], 200);
    }
}