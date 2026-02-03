<?php

namespace App\Helpers;

class CreditApplicationHelper
{
    /**
     * Safely get personal data from credit application
     * Handles both array and object structures
     */
    public static function getPersonalData($application, $key = null)
    {
        try {
            // Get maker array
            $maker = is_array($application->maker) ? $application->maker : [];
            if (empty($maker) || !isset($maker[0])) {
                return $key ? null : [];
            }

            $makerFirst = $maker[0];

            // Get personal_data array
            $personalDataArray = isset($makerFirst['personal_data']) && is_array($makerFirst['personal_data'])
                ? $makerFirst['personal_data']
                : [];

            if (empty($personalDataArray) || !isset($personalDataArray[0])) {
                return $key ? null : [];
            }

            $personalData = $personalDataArray[0];

            if ($key) {
                return $personalData[$key] ?? null;
            }

            return $personalData;
        } catch (\Exception $e) {
            return $key ? null : [];
        }
    }

    /**
     * Safely get job data from credit application
     */
    public static function getJobData($application, $key = null)
    {
        try {
            $maker = is_array($application->maker) ? $application->maker : [];
            if (empty($maker) || !isset($maker[0])) {
                return $key ? null : [];
            }

            $makerFirst = $maker[0];

            $jobDataArray = isset($makerFirst['job_data']) && is_array($makerFirst['job_data'])
                ? $makerFirst['job_data']
                : [];

            if (empty($jobDataArray) || !isset($jobDataArray[0])) {
                return $key ? null : [];
            }

            $jobData = $jobDataArray[0];

            if ($key) {
                return $jobData[$key] ?? null;
            }

            return $jobData;
        } catch (\Exception $e) {
            return $key ? null : [];
        }
    }

    /**
     * Safely get family data from credit application
     */
    public static function getFamilyData($application, $key = null)
    {
        try {
            $maker = is_array($application->maker) ? $application->maker : [];
            if (empty($maker) || !isset($maker[0])) {
                return $key ? null : [];
            }

            $makerFirst = $maker[0];

            $familyDataArray = isset($makerFirst['family_data']) && is_array($makerFirst['family_data'])
                ? $makerFirst['family_data']
                : [];

            if (empty($familyDataArray) || !isset($familyDataArray[0])) {
                return $key ? null : [];
            }

            $familyData = $familyDataArray[0];

            if ($key) {
                return $familyData[$key] ?? null;
            }

            return $familyData;
        } catch (\Exception $e) {
            return $key ? null : [];
        }
    }

    /**
     * Safely get credit data from credit application
     */
    public static function getCreditData($application, $key = null)
    {
        try {
            $maker = is_array($application->maker) ? $application->maker : [];
            if (empty($maker) || !isset($maker[0])) {
                return $key ? null : [];
            }

            $makerFirst = $maker[0];

            $creditDataArray = isset($makerFirst['credit_data']) && is_array($makerFirst['credit_data'])
                ? $makerFirst['credit_data']
                : [];

            if (empty($creditDataArray) || !isset($creditDataArray[0])) {
                return $key ? null : [];
            }

            $creditData = $creditDataArray[0];

            if ($key) {
                return $creditData[$key] ?? null;
            }

            return $creditData;
        } catch (\Exception $e) {
            return $key ? null : [];
        }
    }

    /**
     * Safely get checker data from credit application
     */
    public static function getCheckerData($application, $key = null)
    {
        try {
            $checker = is_array($application->checker) ? $application->checker : [];

            if (empty($checker) || !isset($checker[0])) {
                return $key ? null : [];
            }

            $checkerData = $checker[0];

            if ($key) {
                return $checkerData[$key] ?? null;
            }

            return $checkerData;
        } catch (\Exception $e) {
            return $key ? null : [];
        }
    }

    /**
     * Safely get address from any section
     */
    public static function getAddress($dataArray, $key = null)
    {
        try {
            $addressArray = isset($dataArray['adress']) && is_array($dataArray['adress'])
                ? $dataArray['adress']
                : (isset($dataArray['address']) && is_array($dataArray['address'])
                    ? $dataArray['address']
                    : []);

            if (empty($addressArray) || !isset($addressArray[0])) {
                return $key ? null : [];
            }

            $address = $addressArray[0];

            if ($key) {
                return $address[$key] ?? null;
            }

            return $address;
        } catch (\Exception $e) {
            return $key ? null : [];
        }
    }

    /**
     * Format currency to IDR
     */
    public static function formatCurrency($amount)
    {
        if (!is_numeric($amount)) {
            return 'Rp 0';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Get status badge color
     */
    public static function getStatusColor($status)
    {
        switch ($status) {
            case 'SUBMITTED':
                return 'bg-amber-50 text-amber-600';
            case 'SUCCESS':
                return 'bg-green-50 text-green-600';
            case 'REJECTED':
                return 'bg-red-50 text-red-600';
            default:
                return 'bg-gray-50 text-gray-600';
        }
    }

    /**
     * Get status text in Indonesian
     */
    public static function getStatusText($status)
    {
        switch ($status) {
            case 'SUBMITTED':
                return 'Menunggu';
            case 'SUCCESS':
                return 'Disetujui';
            case 'REJECTED':
                return 'Ditolak';
            default:
                return 'Tidak Diketahui';
        }
    }

    /**
     * Get full address string
     */
    public static function getFullAddress($dataArray)
    {
        $address = self::getAddress($dataArray);

        if (empty($address)) {
            return 'Alamat tidak tersedia';
        }

        $parts = array_filter([
            $address['detail'] ?? '',
            $address['district'] ?? '',
            $address['city'] ?? '',
            $address['province'] ?? '',
            $address['posCode'] ?? '',
        ]);

        return implode(', ', $parts);
    }

    /**
     * Debug helper - print structure of data
     */
    public static function debugStructure($application)
    {
        return [
            'maker_structure' => isset($application->maker) ? 'exists' : 'missing',
            'maker_type' => gettype($application->maker ?? null),
            'maker_count' => is_array($application->maker) ? count($application->maker) : 0,
            'has_personal_data' => isset($application->maker[0]['personal_data']) ? 'yes' : 'no',
            'has_credit_data' => isset($application->maker[0]['credit_data']) ? 'yes' : 'no',
        ];
    }

    /**
     * Get all application data in a structured way
     */
    public static function getAllData($application)
    {
        return [
            'resi_number' => $application->resi_number ?? 'N/A',
            'status' => $application->status ?? 'N/A',
            'response_detail' => $application->response_detail ?? null,
            'office_code' => $application->office_code ?? 'N/A',
            'created_at' => $application->created_at ? $application->created_at->format('d M Y, H:i') : 'N/A',
            'personal' => [
                'name' => self::getPersonalData($application, 'name') ?? 'N/A',
                'nik' => self::getPersonalData($application, 'NIK') ?? 'N/A',
                'npwp' => self::getPersonalData($application, 'NPWP') ?? 'N/A',
                'phone' => self::getPersonalData($application, 'phone') ?? 'N/A',
                'email' => self::getPersonalData($application, 'email') ?? 'N/A',
                'born_date' => self::getPersonalData($application, 'bornDate') ?? 'N/A',
                'born_place' => self::getPersonalData($application, 'bornPlace') ?? 'N/A',
                'gender' => self::getPersonalData($application, 'gender') ?? 'N/A',
            ],
            'job' => [
                'name' => self::getJobData($application, 'name') ?? 'N/A',
                'unit' => self::getJobData($application, 'unit') ?? 'N/A',
                'position' => self::getJobData($application, 'position') ?? 'N/A',
                'status' => self::getJobData($application, 'status') ?? 'N/A',
            ],
            'credit' => [
                'amount' => self::getCreditData($application, 'amount') ?? 0,
                'term' => self::getCreditData($application, 'term') ?? 0,
                'income' => self::getCreditData($application, 'income') ?? 0,
                'additional_income' => self::getCreditData($application, 'additional_income') ?? 0,
                'purposes' => self::getCreditData($application, 'purposes') ?? 'N/A',
            ],
            'checker' => [
                'name' => self::getCheckerData($application, 'name'),
                'npwp' => self::getCheckerData($application, 'NPWP'),
                'checked_date' => self::getCheckerData($application, 'checked_date'),
            ],
        ];
    }
}
