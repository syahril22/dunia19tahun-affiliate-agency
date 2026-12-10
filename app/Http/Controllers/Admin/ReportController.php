<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateAccount;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Employee;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

/**
 * Laporan data dalam format PDF (menggunakan barryvdh/laravel-dompdf).
 */
class ReportController extends Controller
{
    private const TYPES = [
        'articles' => 'Laporan Data Artikel',
        'services' => 'Laporan Data Produk/Layanan',
        'affiliate-accounts' => 'Laporan Data Akun Affiliate',
        'galleries' => 'Laporan Data Galeri',
        'employees' => 'Laporan Data Anggota Tim',
    ];

    public function index()
    {
        return view('admin.reports.index', [
            'types' => self::TYPES,
            'counts' => [
                'articles' => Article::count(),
                'services' => Service::count(),
                'affiliate-accounts' => AffiliateAccount::count(),
                'galleries' => Gallery::count(),
                'employees' => Employee::count(),
            ],
            'articleCategories' => Article::CATEGORIES,
            'articleStatuses' => Article::STATUSES,
            'serviceCategories' => Service::CATEGORIES,
            'platforms' => AffiliateAccount::PLATFORMS,
            'accountStatuses' => AffiliateAccount::STATUSES,
            'galleryCategories' => Gallery::CATEGORIES,
        ]);
    }

    public function generate(Request $request, string $type)
    {
        abort_unless(array_key_exists($type, self::TYPES), 404);

        $filters = $request->validate([
            'status' => ['nullable', 'string', 'max:50'],
            'category' => ['nullable', 'string', 'max:100'],
            'platform' => ['nullable', Rule::in(AffiliateAccount::PLATFORMS)],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'mode' => ['nullable', Rule::in(['download', 'stream', 'preview'])],
        ], [
            'date_to.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
        ]);

        $rows = $this->rows($type, $filters);

        $data = [
            'type' => $type,
            'title' => self::TYPES[$type],
            'rows' => $rows,
            'filters' => array_filter($filters, fn ($v, $k) => $v !== null && $k !== 'mode', ARRAY_FILTER_USE_BOTH),
            'summary' => $this->summary($type, $rows),
            'profile' => CompanyProfile::current(),
            'printedBy' => session('admin_name'),
            'printedAt' => now(),
        ];

        $mode = $filters['mode'] ?? 'stream';
        $fileName = 'laporan-' . $type . '-' . now()->format('Ymd-His') . '.pdf';

        // Mode preview: tampilkan HTML laporan (berguna untuk mengecek tampilan).
        if ($mode === 'preview') {
            return view('admin.reports.pdf', $data + ['isPreview' => true]);
        }

        if (! class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return redirect()
                ->route('admin.reports.index')
                ->with('error', 'Package DomPDF belum terpasang. Jalankan: composer require barryvdh/laravel-dompdf');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', $data + ['isPreview' => false])
            ->setPaper('a4', in_array($type, ['affiliate-accounts', 'articles']) ? 'landscape' : 'portrait');

        return $mode === 'download'
            ? $pdf->download($fileName)
            : $pdf->stream($fileName);
    }

    private function rows(string $type, array $f): Collection
    {
        return match ($type) {
            'articles' => Article::query()
                ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
                ->when($f['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
                ->when($f['date_from'] ?? null, fn ($q, $v) => $q->whereDate('published_at', '>=', $v))
                ->when($f['date_to'] ?? null, fn ($q, $v) => $q->whereDate('published_at', '<=', $v))
                ->orderByDesc('published_at')
                ->get(),

            'services' => Service::query()
                ->when($f['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
                ->when($f['status'] ?? null, fn ($q, $v) => $q->where('is_active', $v === 'aktif'))
                ->orderBy('category')->orderBy('name')
                ->get(),

            'affiliate-accounts' => AffiliateAccount::query()
                ->when($f['platform'] ?? null, fn ($q, $v) => $q->where('platform', $v))
                ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
                ->orderBy('account_name')
                ->get(),

            'galleries' => Gallery::query()
                ->when($f['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
                ->when($f['date_from'] ?? null, fn ($q, $v) => $q->whereDate('taken_at', '>=', $v))
                ->when($f['date_to'] ?? null, fn ($q, $v) => $q->whereDate('taken_at', '<=', $v))
                ->orderByDesc('taken_at')
                ->get(),

            'employees' => Employee::query()
                ->withCount('affiliateAccounts')
                ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
                ->orderBy('name')
                ->get(),
        };
    }

    private function summary(string $type, Collection $rows): array
    {
        return match ($type) {
            'articles' => [
                'Total Artikel' => $rows->count(),
                'Publish' => $rows->where('status', 'Publish')->count(),
                'Draft' => $rows->where('status', 'Draft')->count(),
            ],
            'services' => [
                'Total Layanan' => $rows->count(),
                'Aktif' => $rows->where('is_active', true)->count(),
                'Harga Rata-rata' => 'Rp ' . number_format((float) $rows->avg('price'), 0, ',', '.'),
            ],
            'affiliate-accounts' => [
                'Total Akun' => $rows->count(),
                'TikTok' => $rows->where('platform', 'TikTok')->count(),
                'Shopee' => $rows->where('platform', 'Shopee')->count(),
                'Total Target/Bulan' => number_format($rows->sum('monthly_target'), 0, ',', '.') . ' konten',
            ],
            'galleries' => [
                'Total Foto' => $rows->count(),
                'Kategori' => $rows->pluck('category')->unique()->count(),
            ],
            'employees' => [
                'Total Anggota' => $rows->count(),
                'Aktif' => $rows->where('status', 'Aktif')->count(),
                'Akun Dikelola' => $rows->sum('affiliate_accounts_count'),
            ],
        };
    }
}
