<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\ComplaintService;
use App\Services\CreditApplicationService;
use App\Services\userService;
use App\Services\OfficeService;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{
    protected $creditAppService;
    protected $complaintService;
    protected $userService;
    protected $officeService;

    public function __construct(
        CreditApplicationService $creditAppService,
        ComplaintService $complaintService,
        userService $userService,
        OfficeService $officeService
    ) {
        $this->creditAppService = $creditAppService;
        $this->complaintService = $complaintService;
        $this->userService = $userService;
        $this->officeService = $officeService;
    }

    // ===================================================
    // DASHBOARD
    // ===================================================
public function index()
{
    try {
        // ===== 1. DATA PENGAJUAN KREDIT =====
        $creditData = $this->creditAppService->getIndexData();

        // ===== 2. DATA PENGADUAN =====
        $complaintStats = $this->complaintService->getComplaintStats();
        $pendingComplaints = $this->complaintService->getPendingComplaints();
        $todayPendingComplaints = $this->complaintService->getTodaysPendingComplaints();

        // ===== 3. DATA AKUN =====
        $allUsers = $this->userService->getAllUsers();
        $totalUsers = is_array($allUsers) ? count($allUsers) : $allUsers->count();

        // ===== 4. DATA KANTOR =====
        $allOffices = $this->officeService->getAllOffices();
        $totalOffices = is_array($allOffices) ? count($allOffices) : $allOffices->count();

        // Hitung active offices dengan safe check
        $activeOffices = 0;
        if (is_array($allOffices)) {
            $activeOffices = count(array_filter($allOffices, function($office) {
                $status = is_array($office) ? ($office['status'] ?? 'ACTIVE') : ($office->status ?? 'ACTIVE');
                return $status === 'ACTIVE';
            }));
        } else {
            $activeOffices = $allOffices->filter(function($office) {
                return ($office->status ?? 'ACTIVE') === 'ACTIVE';
            })->count();
        }

        // ===== 5. AKTIVITAS TERBARU =====
        $recentActivities = collect();

        // Ambil recent applications - FIXED
        $recentApplications = collect($creditData['applications'])
            ->sortByDesc(function($app) {
                // Handle both array and object
                return is_array($app) ? ($app['created_at'] ?? null) : ($app->created_at ?? null);
            })
            ->take(5)
            ->map(function($app) {
                // Ensure consistent array format
                if (is_object($app)) {
                    return [
                        'id' => (string)($app->_id ?? $app->id),
                        'type' => 'credit',
                        'activity_type' => 'Pengajuan Kredit Baru',
                        'name' => $app->name ?? '-',
                        'status' => $app->status ?? 'SUBMITTED',
                        'created_at' => $app->created_at ?? null,
                        'resi_number' => $app->resi_number ?? '-',
                    ];
                }
                return [
                    'id' => $app['id'] ?? '-',
                    'type' => 'credit',
                    'activity_type' => 'Pengajuan Kredit Baru',
                    'name' => $app['name'] ?? '-',
                    'status' => $app['status'] ?? 'SUBMITTED',
                    'created_at' => $app['created_at'] ?? null,
                    'resi_number' => $app['resi_number'] ?? '-',
                ];
            });

        // Ambil recent complaints - FIXED
        $recentComplaintsData = collect($pendingComplaints)
            ->sortByDesc(function($complaint) {
                return is_object($complaint) ? $complaint->created_at : ($complaint['created_at'] ?? null);
            })
            ->take(5)
            ->map(function($complaint) {
                if (is_object($complaint)) {
                    return [
                        'id' => (string)($complaint->_id ?? $complaint->id),
                        'type' => 'complaint',
                        'activity_type' => 'Pengaduan Baru',
                        'name' => $complaint->maker[0]['name'] ?? '-',
                        'status' => $complaint->status ?? 'SUBMITTED',
                        'created_at' => $complaint->created_at ?? null,
                        'resi_number' => $complaint->resi_number ?? '-',
                    ];
                }
                return [
                    'id' => $complaint['id'] ?? '-',
                    'type' => 'complaint',
                    'activity_type' => 'Pengaduan Baru',
                    'name' => $complaint['name'] ?? '-',
                    'status' => $complaint['status'] ?? 'SUBMITTED',
                    'created_at' => $complaint['created_at'] ?? null,
                    'resi_number' => $complaint['resi_number'] ?? '-',
                ];
            });

        // Gabungkan dan sort
        $recentActivities = $recentApplications
            ->merge($recentComplaintsData)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        // ===== 6. STATISTIK DASHBOARD =====
        $dashboardStats = [
            // Kantor
            'total_offices' => $totalOffices,
            'active_offices' => $activeOffices,
            'new_offices_count' => 1,

            // Pengajuan Kredit
            'total_applications' => $creditData['applicationTotals'] ?? 0,
            'approved_applications' => $creditData['applicationApproved'] ?? 0,
            'submitted_applications' => $creditData['applicationSubmitted'] ?? 0,
            'today_submitted_applications' => $creditData['applicationTodaySubmitted'] ?? 0,
            'today_approved_applications' => $creditData['applicationTodayApproved'] ?? 0,
            'new_applications_count' => $creditData['applicationTodaySubmitted'] ?? 0,

            // Pengaduan
            'total_complaints' => $complaintStats['total'] ?? 0,
            'pending_complaints' => $complaintStats['pending'] ?? 0,
            'responded_complaints' => $complaintStats['responded'] ?? 0,
            'today_complaints' => is_array($todayPendingComplaints) ? count($todayPendingComplaints) : $todayPendingComplaints->count(),
            'new_complaints_count' => is_array($todayPendingComplaints) ? count($todayPendingComplaints) : $todayPendingComplaints->count(),

            // Akun
            'total_users' => $totalUsers,
            'active_users' => is_array($allUsers)
                ? count(array_filter($allUsers, function($user) {
                    $isActive = is_array($user) ? ($user['is_active'] ?? 'ACTIVE') : ($user->is_active ?? 'ACTIVE');
                    return $isActive === 'ACTIVE';
                }))
                : collect($allUsers)->filter(function($user) {
                    return ($user['is_active'] ?? 'ACTIVE') === 'ACTIVE';
                })->count(),
        ];

        Log::info('Super Admin Dashboard accessed', [
            'officer' => Auth::user()->name ?? 'Unknown',
            'stats' => $dashboardStats
        ]);

        return view('officer.superAdmin.index', [
            'stats' => $dashboardStats,
            'recentActivities' => $recentActivities,
            'applications' => $creditData['applications'] ?? [],
        ]);

    } catch (\Exception $e) {
        Log::error('Error loading Super Admin dashboard', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        // Return view dengan data kosong
        return view('officer.superAdmin.index', [
            'stats' => [
                'total_offices' => 0,
                'active_offices' => 0,
                'new_offices_count' => 0,
                'total_applications' => 0,
                'approved_applications' => 0,
                'submitted_applications' => 0,
                'today_submitted_applications' => 0,
                'today_approved_applications' => 0,
                'new_applications_count' => 0,
                'total_complaints' => 0,
                'pending_complaints' => 0,
                'responded_complaints' => 0,
                'today_complaints' => 0,
                'new_complaints_count' => 0,
                'total_users' => 0,
                'active_users' => 0,
            ],
            'recentActivities' => collect(),
            'applications' => [],
        ])->with('error', 'Gagal memuat data dashboard: ' . $e->getMessage());
    }
}

    // ===================================================
    // PENGAJUAN KREDIT
    // ===================================================
    public function application()
    {
        try {
            $submittedApplications = $this->creditAppService->getSubmittedApplications();
            $formattedData = $this->creditAppService->formatApplicationsForTable($submittedApplications);

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Kelola Pengajuan Kredit | e-Form Bank Lampung',
                'heading' => 'Kelola Pengajuan Kredit',
                'subHeading' => 'Daftar pengajuan kredit yang perlu ditangani',
                'title' => 'Tabel Pengajuan Kredit',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                    ['label' => 'Pengajuan Kredit', 'url' => route('admin.application')],
                ],

                'tableHeader' => ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'credit_amount', 'type' => 'currency', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                ],

                'datas' => $formattedData,
                'searchPlaceholder' => 'Cari pengajuan kredit...',

                'showActions' => true,
                'actions' => [
                    'delete' => [
                        'route' => fn($data) => route('admin.application.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('admin.application.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => true,
                'deleteModal' => [
                    'header' => 'Hapus Pengajuan Kredit',
                    'description' => 'Apakah Anda yakin ingin menghapus pengajuan kredit ini?'
                ],

                'emptyMessage' => 'Tidak ada pengajuan kredit.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading credit applications', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat daftar pengajuan kredit');
        }
    }

    public function applicationHistory()
    {
        try {
            $approved = $this->creditAppService->getApprovedApplications();
            $rejected = $this->creditAppService->getRejectedApplications();
            $mergedApplications = $approved->merge($rejected)->sortByDesc('created_at');
            $formattedData = $this->creditAppService->formatApplicationsForTable($mergedApplications);

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Histori Pengajuan Kredit | e-Form Bank Lampung',
                'heading' => 'Histori Pengajuan Kredit',
                'subHeading' => 'Daftar pengajuan kredit yang telah diproses',
                'title' => 'Tabel Histori Pengajuan Kredit',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                    ['label' => 'Pengajuan Kredit', 'url' => route('admin.application')],
                    ['label' => 'Histori', 'url' => route('admin.application.history')],
                ],

                'tableHeader' => ['Nama', 'Email', 'No Telepon', 'Jumlah Kredit', 'Status', 'Tanggal Proses'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'credit_amount', 'type' => 'currency', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                    ['key' => 'processed_at', 'type' => 'date', 'align' => 'start'],
                ],

                'datas' => $formattedData,
                'searchPlaceholder' => 'Cari histori pengajuan...',

                'showActions' => true,
                'actions' => [
                    'edit' => [
                        'route' => fn($data) => route('admin.application.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => false,
                'emptyMessage' => 'Belum ada histori pengajuan kredit.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading credit application history', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat histori pengajuan kredit');
        }
    }

    public function applicationDetail($id)
    {
        try {
            $application = $this->creditAppService->getApplicationDetail($id);
            if (!$application) {
                Log::warning('Credit application not found', ['id' => $id]);
                return redirect()->back()->with('error', 'Pengajuan kredit tidak ditemukan');
            }

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Pengajuan Kredit', 'url' => route('admin.application')],
                ['label' => 'Detail', 'url' => '#'],
            ];

            return view('officer.superAdmin.applicationDetail', compact('application', 'breadcrumbs'));
        } catch (\Exception $e) {
            Log::error('Error loading credit application detail', [
                'id' => $id,
                'error' => $e->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Gagal memuat detail pengajuan kredit');
        }
    }

    public function applicationDelete($id)
    {
        try {
            $result = $this->creditAppService->deleteApplication($id);
            if ($result['success']) {
                Log::info('Credit application deleted', [
                    'id' => $id,
                    'officer' => Auth::user()->name ?? 'Unknown'
                ]);
                return redirect()->back()->with('success', $result['message']);
            }
            return redirect()->back()->with('error', $result['message']);
        } catch (\Exception $e) {
            Log::error('Error deleting credit application', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menghapus pengajuan kredit');
        }
    }

    // ===================================================
    // PENGADUAN
    // ===================================================
    public function complaint()
    {
        try {
            // 1. Ambil Data Mentah
            $pendingComplaints = $this->complaintService->getPendingComplaints();

            // 2. Format Menggunakan Service (Logic Credit)
            $formattedData = $this->complaintService->formatComplaintsForTable($pendingComplaints);

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Kelola Pengaduan | e-Form Bank Lampung',
                'heading' => 'Kelola Pengaduan',
                'subHeading' => 'Daftar pengaduan yang perlu ditangani',
                'title' => 'Tabel Pengaduan',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                    ['label' => 'Pengaduan', 'url' => route('admin.complaint')],
                ],

                'tableHeader' => ['Nama', 'Subjek', 'Email', 'No Telepon', 'Status'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'subject', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                ],

                'datas' => $formattedData, // Gunakan data yang sudah diformat
                'searchPlaceholder' => 'Cari pengaduan...',

                'showActions' => true,
                'actions' => [
                    'delete' => [
                        // ID sudah aman berupa string dari formatter
                        'route' => fn($data) => route('admin.complaint.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('admin.complaint.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => true,
                'deleteModal' => [
                    'header' => 'Hapus Pengaduan',
                    'description' => 'Apakah Anda yakin ingin menghapus pengaduan ini?'
                ],

                'emptyMessage' => 'Tidak ada pengaduan.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading complaints', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat daftar pengaduan');
        }
    }

    public function complaintHistory()
    {
        try {
            // 1. Ambil Data Mentah
            $respondedComplaints = $this->complaintService->getRespondedComplaints();

            // 2. Format Menggunakan Service
            $formattedData = $this->complaintService->formatComplaintsForTable($respondedComplaints);

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Histori Pengaduan | e-Form Bank Lampung',
                'heading' => 'Histori Pengaduan',
                'subHeading' => 'Daftar pengaduan yang telah ditangani',
                'title' => 'Tabel Histori Pengaduan',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                    ['label' => 'Pengaduan', 'url' => route('admin.complaint')],
                    ['label' => 'Histori', 'url' => route('admin.complaint.history')],
                ],

                'tableHeader' => ['Nama', 'Subjek', 'Email', 'No Telepon', 'Status', 'Tanggal Ditangani'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'subject', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'phone', 'align' => 'start'],
                    ['key' => 'status', 'type' => 'status', 'align' => 'center'],
                    ['key' => 'respond_date', 'type' => 'date', 'align' => 'start'],
                ],

                'datas' => $formattedData, // Gunakan data yang sudah diformat
                'searchPlaceholder' => 'Cari histori pengaduan...',

                'showActions' => true,
                'actions' => [
                    'edit' => [
                        'route' => fn($data) => route('admin.complaint.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => false,
                'emptyMessage' => 'Belum ada histori pengaduan.',
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading complaint history', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat histori pengaduan');
        }
    }

public function complaintDetail($id)
    {
        try {
            $heading = 'Detail Pengaduan';
            $subHeading = 'Informasi lengkap pengaduan nasabah';
            $title = 'Detail Pengaduan';
            // Log untuk debugging
            Log::info('Accessing complaint detail', [
                'id' => $id,
                'id_type' => gettype($id),
                'id_length' => strlen($id),
                'officer' => Auth::user()->name ?? 'Unknown'
            ]);

            $complaint = $this->complaintService->getComplaintById($id);

            // Log hasil query
            Log::info('Complaint query result', [
                'id' => $id,
                'found' => $complaint !== null,
                'complaint_data' => $complaint ? json_encode($complaint) : 'null'
            ]);

            if (!$complaint) {
                Log::warning('Complaint not found', ['id' => $id]);
                return redirect()->route('admin.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Pengaduan', 'url' => route('admin.complaint')],
                ['label' => 'Detail', 'url' => '#'],
            ];

            // PERBAIKAN: Typo pada nama view
            return view('officer.superAdmin.complaintDetail', compact('complaint', 'breadcrumbs', 'title', 'heading', 'subHeading'));

        } catch (\Exception $e) {
            Log::error('Error loading complaint detail', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('admin.complaint')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function complaintDelete($id)
    {
        try {
            $result = $this->complaintService->deleteComplaint($id);
            if (!$result) {
                return redirect()->route('admin.complaint')
                    ->with('error', 'Pengaduan tidak ditemukan.');
            }
            Log::info('Complaint deleted', ['id' => $id, 'officer' => Auth::user()->name ?? 'Unknown']);
            return redirect()->route('admin.complaint')
                ->with('success', 'Pengaduan berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting complaint', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('admin.complaint')
                ->with('error', 'Gagal menghapus pengaduan');
        }
    }

    // ===================================================
    // AKUN
    // ===================================================
    public function account()
    {
        try {
            $accounts = $this->userService->getAllUsers();

            return view('officer.superAdmin.table', [
                'pageTitle' => 'Kelola Akun | e-Form Bank Lampung',
                'heading' => 'Kelola Akun',
                'subHeading' => 'Daftar akun yang tersedia di sistem',
                'title' => 'Tabel Akun',

                'breadcrumbs' => [
                    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                    ['label' => 'Akun', 'url' => route('admin.account')],
                ],

                'tableHeader' => ['Nama', 'Email', 'Role', 'Kantor', 'Status'],
                'tableColumns' => [
                    ['key' => 'name', 'align' => 'start'],
                    ['key' => 'email', 'align' => 'start'],
                    ['key' => 'role', 'type' => 'badge', 'align' => 'center'],
                    ['key' => 'office_name', 'align' => 'start'],
                    ['key' => 'is_active', 'type' => 'status', 'align' => 'center'],
                ],

                'datas' => $accounts,
                'searchPlaceholder' => 'Cari akun...',

                'showActions' => true,
                'actions' => [
                    'delete' => [
                        'route' => fn($data) => route('admin.account.delete', $data['id'])
                    ],
                    'edit' => [
                        'route' => fn($data) => route('admin.account.detail', $data['id']),
                        'title' => 'Lihat Detail'
                    ],
                ],

                'showDeleteModal' => true,
                'deleteModal' => [
                    'header' => 'Hapus Akun',
                    'description' => 'Apakah Anda yakin ingin menghapus akun ini? Tindakan ini tidak dapat dikembalikan.'
                ],

                'emptyMessage' => 'Tidak ada akun yang tersedia.',

                'showAddButton' => true,
                'addButton' => [
                    'label' => 'Tambah Akun',
                    'url' => route('admin.account.add'),
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading accounts', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memuat daftar akun');
        }
    }

    public function accountDetail($id)
    {
        try {
            $account = $this->userService->getUserDetail($id);
            if (!$account) {
                return redirect()->route('admin.account')->with('error', 'Akun tidak ditemukan.');
            }

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Akun', 'url' => route('admin.account')],
                ['label' => 'Detail', 'url' => '#'],
            ];

            return view('officer.superAdmin.accountDetail', compact('account', 'breadcrumbs'));
        } catch (\Exception $e) {
            Log::error('Error loading account detail', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('admin.account')->with('error', 'Gagal memuat detail akun');
        }
    }

    public function accountEdit($id)
    {
        try {
            $account = $this->userService->getUserDetail($id);
            if (!$account) {
                return redirect()->route('admin.account')->with('error', 'Akun tidak ditemukan.');
            }

            $offices = $this->officeService->getAllOffices();

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Akun', 'url' => route('admin.account')],
                ['label' => 'Edit', 'url' => '#'],
            ];

            return view('officer.superAdmin.accountEdit', compact('account', 'offices', 'breadcrumbs'));
        } catch (\Exception $e) {
            Log::error('Error loading account edit', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('admin.account')->with('error', 'Gagal memuat form edit akun');
        }
    }

    public function accountAdd()
    {
        try {
            $offices = $this->officeService->getAllOffices();

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Akun', 'url' => route('admin.account')],
                ['label' => 'Tambah', 'url' => '#'],
            ];

            return view('officer.superAdmin.accountAdd', compact('breadcrumbs', 'offices'));
        } catch (\Exception $e) {
            Log::error('Error loading account add form', ['error' => $e->getMessage()]);
            return redirect()->route('admin.account')->with('error', 'Gagal memuat form tambah akun');
        }
    }

    public function accountStore(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6|confirmed',
                'role' => 'required|string',
                'office_code' => 'required|string',
                'npp' => 'required|string|unique:users',
            ]);

            $result = $this->userService->createUser($request->all());

            Log::info('Account created', [
                'name' => $request->name,
                'officer' => Auth::user()->name ?? 'Unknown'
            ]);

            return redirect()->route('admin.account')->with('success', 'Akun berhasil ditambahkan');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Error creating account', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function accountUpdate(Request $request, $id)
{
    try {
        // Ambil user yang akan diupdate
        $user = $this->userService->getUserDetail($id);

        // Dapatkan ID yang benar (untuk MongoDB gunakan _id)
        $userId = $user->_id ?? $user->id;

        // LOG untuk debugging
        Log::info('Updating user', [
            'user_id' => $userId,
            'current_username' => $user->username,
            'current_email' => $user->email,
            'current_npp' => $user->npp,
            'new_username' => $request->username,
            'new_email' => $request->email,
            'new_npp' => $request->npp,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($userId, '_id')
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId, '_id')
            ],
            'role' => 'required|string',
            'office_code' => 'required|string',
            'npp' => [
                'required',
                'string',
                Rule::unique('users', 'npp')->ignore($userId, '_id')
            ],
            'confirm_npp' => 'required|string',
            'password' => 'nullable|string|min:6', // password optional
        ]);

        Log::info('Validation passed');

        $result = $this->userService->updateUser($userId, $request->except(['confirm_npp', 'password_confirmation']), $request->confirm_npp);

        Log::info('Account updated', ['id' => $userId, 'officer' => Auth::user()->name ?? 'Unknown']);

        return redirect()->route('admin.account')->with('success', 'Akun berhasil diperbarui');

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation Error', [
            'errors' => $e->errors(),
            'messages' => $e->getMessage()
        ]);
        return redirect()->back()->withInput()->withErrors($e->errors());
    } catch (\Exception $e) {
        Log::error('Error updating account', [
            'id' => $id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return redirect()->back()->withInput()->with('error', $e->getMessage());
    }
}

    public function accountDelete(Request $request, $id)
{
    try {
        // Validasi NPP konfirmasi
        $request->validate([
            'confirm_npp' => 'required|string',
        ]);

        if (Auth::id() == $id) {
            return redirect()->route('admin.account')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Get user to confirm NPP
        $user = $this->userService->getUserDetail($id);

        // Validasi NPP sesuai
        if ($user->npp !== $request->confirm_npp) {
            return redirect()->back()
                ->with('error', 'NPP yang Anda masukkan tidak sesuai. Penghapusan akun dibatalkan.');
        }

        $result = $this->userService->deleteUser($id, $request->confirm_npp);

        Log::info('Account deleted', [
            'id' => $id,
            'name' => $user->name,
            'npp' => $user->npp,
            'officer' => Auth::user()->name ?? 'Unknown'
        ]);

        return redirect()->route('admin.account')
            ->with('success', 'Akun berhasil dihapus');

    } catch (\Exception $e) {
        Log::error('Error deleting account', [
            'id' => $id,
            'error' => $e->getMessage()
        ]);
        return redirect()->route('admin.account')
            ->with('error', 'Gagal menghapus akun: ' . $e->getMessage());
    }
}

    // ===================================================
    // KANTOR
    // ===================================================
public function office()
{
    try {
        $offices = $this->officeService->getFormattedOffices();

        return view('officer.superAdmin.table', [
            'pageTitle' => 'Kelola Kantor | e-Form Bank Lampung',
            'heading' => 'Kelola Kantor Cabang',
            'subHeading' => 'Daftar kantor cabang yang tersedia',
            'title' => 'Tabel Kantor Cabang',

            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Kantor', 'url' => route('admin.office')],
            ],

            'tableHeader' => ['Nama Kantor', 'Kode Kantor', 'Status'],
            'tableColumns' => [
                ['key' => 'name', 'align' => 'start'],
                ['key' => 'code', 'align' => 'start'],
                ['key' => 'status', 'type' => 'status', 'align' => 'center'],
            ],

            'datas' => $offices,
            'searchPlaceholder' => 'Cari kantor cabang...',

            'showActions' => true,
            'actions' => [
                'edit' => [
                    'route' => fn($data) => route('admin.office.manage', $data['id']),
                    'title' => 'Kelola'
                ],
            ],

            'showDeleteModal' => false,
            'emptyMessage' => 'Tidak ada kantor cabang.',
        ]);

    } catch (\Exception $e) {
        Log::error('Error loading offices', ['error' => $e->getMessage()]);
        return back()->with('error', 'Gagal memuat daftar kantor cabang');
    }
}

    public function officeManagement($officeCode)
    {
        try {
            $result = $this->officeService->getOfficeDetail($officeCode);

            $office = $result['office'];
            $employees = $result['employees'];

            // Format office data
            $formattedOffice = [
                'id'        => $office->office_code,
                'name'      => $office->name,
                'code'      => $office->office_code,
                'address'   => $office->address ?? '-',
                'status' => $office->status??'-',
                'employees' => $employees->map(function ($emp) {
                    return [
                        'id'          => $emp->_id ?? $emp->id,
                        'name'        => $emp->name        ?? '-',
                        'username'    => $emp->username     ?? '-',
                        'role'        => $emp->role         ?? '-',
                        'email'       => $emp->email        ?? '-',
                        'npp'         => $emp->npp          ?? '-',
                        'office_code' => $emp->office_code  ?? '-',
                        'office_name' => $emp->office_name  ?? '-',
                    ];
                })->toArray(),
            ];

            $breadcrumbs = [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Kantor',    'url' => route('admin.office')],
                ['label' => 'Kelola',    'url' => '#'],
            ];

            return view('officer.superAdmin.officeManagement', [
                'office'      => $formattedOffice,
                'breadcrumbs' => $breadcrumbs,
            ]);

        } catch (\Exception $e) {
            Log::error('Error loading office management', [
                'office_code' => $officeCode,
                'error'       => $e->getMessage(),
            ]);
            return redirect()->route('admin.office')
                ->with('error', 'Gagal memuat data kantor: ' . $e->getMessage());
        }
    }

    // ── NEW: Handle form submit dari modal Edit Cabang ──
    public function officeUpdate(Request $request, $officeCode)
    {
        try {
            $request->validate([
                'office_name'    => 'required|string|max:255',
                'office_address' => 'nullable|string|max:500',
            ]);

            $data = [
                'name'    => $request->office_name,
                'address' => $request->office_address ?? '',
            ];

            $this->officeService->updateOffice($officeCode, $data);

            Log::info('Office updated', [
                'office_code' => $officeCode,
                'officer'     => Auth::user()->name ?? 'Unknown',
            ]);

            return redirect()->route('admin.office.manage', $officeCode)
                ->with('success', 'Cabang berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withInput()->withErrors($e->errors());

        } catch (\Exception $e) {
            Log::error('Error updating office', [
                'office_code' => $officeCode,
                'error'       => $e->getMessage(),
            ]);
            return redirect()->back()->withInput()
                ->with('error', 'Gagal memperbarui cabang: ' . $e->getMessage());
        }
    }

    public function officeFreeze(Request $request, $officeCode)
    {
        try {
            $this->officeService->freezeOffice($officeCode);

            Log::info('Office frozen', [
                'office_code' => $officeCode,
                'officer'     => Auth::user()->name ?? 'Unknown',
            ]);

            return redirect()->route('admin.office.manage', $officeCode)
                ->with('success', 'Kantor berhasil dibekukan.');

        } catch (\Exception $e) {
            Log::error('Error freezing office', [
                'office_code' => $officeCode,
                'error'       => $e->getMessage(),
            ]);
            return redirect()->back()
                ->with('error', 'Gagal membekukan kantor: ' . $e->getMessage());
        }
    }

    public function officeUnFreeze(Request $request, $officeCode)
    {
        try {
            $this->officeService->activateOffice($officeCode);

            Log::info('Office unfrozen', [
                'office_code' => $officeCode,
                'officer'     => Auth::user()->name ?? 'Unknown',
            ]);

            return redirect()->route('admin.office.manage', $officeCode)
                ->with('success', 'Kantor berhasil dibuka kembali.');

        } catch (\Exception $e) {
            Log::error('Error unfreezing office', [
                'office_code' => $officeCode,
                'error'       => $e->getMessage(),
            ]);
            return redirect()->back()
                ->with('error', 'Gagal membuka pembekuan kantor: ' . $e->getMessage());
        }
    }
}
