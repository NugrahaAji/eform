<?php

namespace App\Repositories;

use App\Models\Office;

class OfficeRepository
{
    protected $model;

    public function __construct(Office $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function findByCode($officeCode)
    {
        return $this->model->where('office_code', $officeCode)->first();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($officeCode, array $data)
    {
        $office = $this->findByCode($officeCode);
        if ($office) {
            $office->update($data);
            return $office;
        }
        return null;
    }

    public function delete($officeCode)
    {
        $office = $this->findByCode($officeCode);
        if ($office) {
            return $office->delete();
        }
        return false;
    }

    public function getActiveOffices()
    {
        return $this->model->where('status', Office::STATUS_ACTIVE)->orderBy('created_at', 'desc')->get();
    }
    public function getFrozenOffices()
    {
        return $this->model->where('status', Office::STATUS_FROZEN)->orderBy('created_at', 'desc')->get();
    }

    public function freezeOffice($officeCode)
    {
        return $this->update($officeCode, ['status' => Office::STATUS_FROZEN]);
    }

    public function activateOffice($officeCode)
    {
        return $this->update($officeCode, ['status' => Office::STATUS_ACTIVE]);
    }
}
