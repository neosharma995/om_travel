<?php

namespace App\Models;

use App\Models\Concerns\HasSeoMetadata;
use Database\Factories\PlacementJobFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlacementJob extends Model
{
    /** @use HasFactory<PlacementJobFactory> */
    use HasFactory;

    use HasSeoMetadata;

    public const STATUSES = [
        'open' => 'Open',
        'closed' => 'Closed',
        'draft' => 'Draft',
    ];

    public const JOB_TYPES = [
        'full-time' => 'Full-Time',
        'part-time' => 'Part-Time',
        'internship' => 'Internship',
        'contract' => 'Contract',
    ];

    public const WORK_MODES = [
        'on-site' => 'On-Site',
        'hybrid' => 'Hybrid',
        'remote' => 'Remote',
    ];

    protected $fillable = [
        'title',
        'slug',
        'company_name',
        'department',
        'job_type',
        'work_mode',
        'location',
        'salary_package',
        'experience_level',
        'eligibility',
        'openings_count',
        'skills',
        'summary',
        'description',
        'responsibilities',
        'deadline',
        'status',
        'is_featured',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'robots',
    ];

    /**
     * @return HasMany<PlacementApplication, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(PlacementApplication::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    #[Scope]
    protected function open(Builder $query): void
    {
        $query->where('status', 'open')
            ->where(function (Builder $sub): void {
                $sub->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', now()->toDateString());
            });
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('id');
    }

    public function isAcceptingApplications(): bool
    {
        if ($this->status !== 'open') {
            return false;
        }

        if ($this->deadline !== null && $this->deadline->lt(now()->startOfDay())) {
            return false;
        }

        return true;
    }

    public function jobTypeLabel(): string
    {
        return self::JOB_TYPES[$this->job_type] ?? ucfirst(str_replace('-', ' ', $this->job_type));
    }

    public function workModeLabel(): string
    {
        return self::WORK_MODES[$this->work_mode] ?? ucfirst(str_replace('-', ' ', $this->work_mode));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * @return array<int, string>
     */
    public function responsibilityLines(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->responsibilities) ?: [];

        return array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'deadline' => 'date',
            'is_featured' => 'boolean',
            'openings_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }
}
