<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Organization\StoreMembershipRequest;
use App\Http\Requests\Admin\Organization\StorePeriodRequest;
use App\Http\Requests\Admin\Organization\StorePersonRequest;
use App\Http\Requests\Admin\Organization\StorePositionRequest;
use App\Http\Requests\Admin\Organization\StoreUnitRequest;
use App\Http\Requests\Admin\Organization\UpdatePersonRequest;
use App\Models\MediaAsset;
use App\Models\OrganizationMembership;
use App\Models\OrganizationPeriod;
use App\Models\OrganizationUnit;
use App\Models\Person;
use App\Models\Position;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', OrganizationPeriod::class);

        $periods = OrganizationPeriod::query()->orderByDesc('starts_on')->get();
        $selectedPeriod = $request->filled('period_id')
            ? $periods->firstWhere('id', (int) $request->input('period_id'))
            : ($periods->firstWhere('is_current', true) ?? $periods->first());

        $memberships = $selectedPeriod
            ? $selectedPeriod->memberships()->with(['unit', 'position', 'person.photo'])->get()
            : collect();

        return view('admin.organization.index', [
            'periods' => $periods,
            'selectedPeriod' => $selectedPeriod,
            'units' => OrganizationUnit::query()->with('parent')->orderBy('sort_order')->orderBy('name')->get(),
            'positions' => Position::query()->orderBy('level')->orderBy('name')->get(),
            'people' => Person::query()->with('photo')->orderBy('name')->get(),
            'memberships' => $memberships,
            'mediaAssets' => MediaAsset::query()->where('mime', 'like', 'image/%')->latest()->limit(50)->get(),
        ]);
    }

    public function storePeriod(StorePeriodRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $slug = $this->uniquePeriodSlug($data['name']);

        $period = DB::transaction(function () use ($data, $slug): OrganizationPeriod {
            if (! empty($data['is_current'])) {
                OrganizationPeriod::query()->update(['is_current' => false]);
            }

            return OrganizationPeriod::query()->create([
                'name' => $data['name'],
                'slug' => $slug,
                'starts_on' => $data['starts_on'],
                'ends_on' => $data['ends_on'] ?? null,
                'is_current' => (bool) ($data['is_current'] ?? false),
                'is_published' => (bool) ($data['is_published'] ?? false),
            ]);
        });

        $this->auditLogger->log('org.period.created', $request->user(), $period, ['name' => $period->name]);

        return redirect()
            ->route('admin.organization.index', ['period_id' => $period->id])
            ->with('status', 'Periode kepengurusan berhasil ditambahkan.');
    }

    public function setCurrentPeriod(Request $request, OrganizationPeriod $period): RedirectResponse
    {
        $this->authorize('update', $period);

        DB::transaction(function () use ($period): void {
            OrganizationPeriod::query()->where('id', '!=', $period->id)->update(['is_current' => false]);
            $period->update(['is_current' => true]);
        });

        $this->auditLogger->log('org.period.set_current', $request->user(), $period, ['name' => $period->name]);

        return redirect()
            ->route('admin.organization.index', ['period_id' => $period->id])
            ->with('status', "Periode aktif diubah ke {$period->name}. Arsip periode lain tetap tersimpan.");
    }

    public function togglePublishPeriod(Request $request, OrganizationPeriod $period): RedirectResponse
    {
        $this->authorize('update', $period);

        $period->update(['is_published' => ! $period->is_published]);
        $this->auditLogger->log('org.period.visibility_changed', $request->user(), $period, [
            'is_published' => $period->is_published,
        ]);

        return redirect()
            ->route('admin.organization.index', ['period_id' => $period->id])
            ->with('status', $period->is_published ? 'Periode dipublikasikan.' : 'Periode disembunyikan dari publik.');
    }

    public function storeUnit(StoreUnitRequest $request): RedirectResponse
    {
        $unit = OrganizationUnit::query()->create([
            'name' => $request->validated('name'),
            'parent_id' => $request->validated('parent_id'),
            'sort_order' => (int) ($request->validated('sort_order') ?? 0),
            'description' => $request->validated('description'),
        ]);

        $this->auditLogger->log('org.unit.created', $request->user(), $unit, ['name' => $unit->name]);

        return redirect()
            ->route('admin.organization.index')
            ->with('status', 'Unit organisasi berhasil ditambahkan.');
    }

    public function storePosition(StorePositionRequest $request): RedirectResponse
    {
        $position = Position::query()->create($request->validated());

        $this->auditLogger->log('org.position.created', $request->user(), $position, ['name' => $position->name]);

        return redirect()
            ->route('admin.organization.index')
            ->with('status', 'Jabatan berhasil ditambahkan.');
    }

    public function storePerson(StorePersonRequest $request): RedirectResponse
    {
        $hasConsent = $request->boolean('has_consent');

        $person = Person::query()->create([
            'name' => $request->validated('name'),
            'photo_media_id' => $request->validated('photo_media_id'),
            'bio' => $request->validated('bio'),
            'consent_at' => $hasConsent ? now() : null,
            'is_active' => true,
        ]);

        $this->auditLogger->log('org.person.created', $request->user(), $person, [
            'has_consent' => $hasConsent,
        ]);

        return redirect()
            ->route('admin.organization.index')
            ->with('status', 'Profil pengurus berhasil ditambahkan.');
    }

    public function togglePersonConsent(Request $request, Person $person): RedirectResponse
    {
        $this->authorize('update', $person);

        $person->update([
            'consent_at' => $person->consent_at ? null : now(),
        ]);

        $this->auditLogger->log('org.person.consent_updated', $request->user(), $person, [
            'has_consent' => $person->consent_at !== null,
        ]);

        return redirect()
            ->route('admin.organization.index')
            ->with('status', 'Status persetujuan publikasi pengurus diperbarui.');
    }

    public function updatePerson(UpdatePersonRequest $request, Person $person): RedirectResponse
    {
        $person->update($request->validated());

        $this->auditLogger->log('org.person.updated', $request->user(), $person, [
            'photo_media_id' => $person->photo_media_id,
        ]);

        return redirect()
            ->route('admin.organization.index')
            ->with('status', "Profil dan foto {$person->name} berhasil diperbarui.");
    }

    public function storeMembership(StoreMembershipRequest $request): RedirectResponse
    {
        $membership = OrganizationMembership::query()->create([
            'period_id' => $request->validated('period_id'),
            'unit_id' => $request->validated('unit_id'),
            'position_id' => $request->validated('position_id'),
            'person_id' => $request->validated('person_id'),
            'sort_order' => (int) ($request->validated('sort_order') ?? 0),
        ]);

        $this->auditLogger->log('org.membership.created', $request->user(), $membership, [
            'period_id' => $membership->period_id,
        ]);

        return redirect()
            ->route('admin.organization.index', ['period_id' => $membership->period_id])
            ->with('status', 'Penempatan pengurus berhasil ditambahkan.');
    }

    public function destroyMembership(Request $request, OrganizationMembership $membership): RedirectResponse
    {
        $this->authorize('delete', $membership);

        $periodId = $membership->period_id;
        $membership->delete();

        $this->auditLogger->log('org.membership.deleted', $request->user(), $membership, [
            'period_id' => $periodId,
        ]);

        return redirect()
            ->route('admin.organization.index', ['period_id' => $periodId])
            ->with('status', 'Penempatan pengurus berhasil dihapus.');
    }

    private function uniquePeriodSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'periode';
        $slug = $base;
        $counter = 2;

        while (OrganizationPeriod::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
