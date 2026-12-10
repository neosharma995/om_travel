<?php

namespace App\Models;

use Database\Factories\PlacementApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PlacementApplication extends Model
{
    /** @use HasFactory<PlacementApplicationFactory> */
    use HasFactory;

    public const STATUSES = [
        'submitted' => 'Submitted',
        'shortlisted' => 'Shortlisted',
        'interview_scheduled' => 'Interview Scheduled',
        'placed' => 'Placed',
        'rejected' => 'Not Selected',
    ];

    protected $fillable = [
        'placement_job_id',
        'user_id',
        'application_code',
        'full_name',
        'email',
        'phone',
        'city',
        'qualification',
        'institution',
        'graduation_year',
        'experience_years',
        'current_role',
        'skills',
        'portfolio_url',
        'linkedin_url',
        'cover_letter',
        'resume_path',
        'resume_original_name',
        'resume_size',
        'status',
        'interview_at',
        'interview_mode',
        'placed_company',
        'placed_package',
        'admin_notes',
    ];

    /**
     * @return BelongsTo<PlacementJob, $this>
     */
    public function job(): BelongsTo
    {
        return $this->belongsTo(PlacementJob::class, 'placement_job_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function forApplicant(Builder $query, User $user): void
    {
        $query->where(function (Builder $sub) use ($user): void {
            $sub->where('user_id', $user->id)
                ->orWhereRaw('LOWER(email) = ?', [strtolower($user->email)]);
        });
    }

    public function belongsToUser(?User $user): bool
    {
        if (! $user instanceof User) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($this->user_id !== null && (int) $this->user_id === (int) $user->id) {
            return true;
        }

        return strtolower((string) $this->email) === strtolower($user->email);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'placed' => 'badge-success',
            'shortlisted', 'interview_scheduled' => 'badge-info',
            'rejected' => 'badge-danger',
            default => 'badge-warning',
        };
    }

    public function formattedResumeSize(): string
    {
        if ($this->resume_size <= 0) {
            return 'PDF/DOC';
        }

        if ($this->resume_size < 1024) {
            return $this->resume_size.' B';
        }

        if ($this->resume_size < 1048576) {
            return number_format($this->resume_size / 1024, 1).' KB';
        }

        return number_format($this->resume_size / 1048576, 2).' MB';
    }

    public function hasStoredResume(): bool
    {
        return $this->resume_path !== '' && Storage::disk('local')->exists($this->resume_path);
    }

    public static function generateApplicationCode(): string
    {
        do {
            $code = 'PLC-'.now()->format('ym').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::query()->where('application_code', $code)->exists());

        return $code;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'resume_size' => 'integer',
            'interview_at' => 'datetime',
        ];
    }
}
