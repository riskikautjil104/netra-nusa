<?php

namespace App\Support;

use App\Models\OrganizationMembership;
use App\Models\OrganizationPeriod;
use App\Models\OrganizationUnit;
use App\Models\Person;
use App\Models\Position;
use Illuminate\Support\Collection;

class DefaultOrganizationContent
{
    /**
     * @return array{
     *     periods: Collection<int, OrganizationPeriod>,
     *     activePeriod: OrganizationPeriod,
     *     memberships: Collection<int, OrganizationMembership>,
     *     units: Collection<int, OrganizationUnit>
     * }
     */
    public static function data(): array
    {
        $period = new OrganizationPeriod([
            'name' => 'Struktur Organisasi NETRA NUSA',
            'slug' => 'struktur-organisasi-netra-nusa',
            'is_current' => true,
            'is_published' => true,
        ]);
        $period->setAttribute('id', 1);

        $timProgram = new OrganizationUnit([
            'name' => 'Tim Program',
            'sort_order' => 1,
        ]);
        $timProgram->setAttribute('id', 1);

        $director = self::makePosition(1, 'Direktur');
        $treasurer = self::makePosition(2, 'Bendahara');
        $programManager = self::makePosition(3, 'Program Manager');
        $fisheriesCoordinator = self::makePosition(4, 'Fisheries and Community Coordinator');
        $financeOfficer = self::makePosition(5, 'Finance and Admin Officer');
        $siteEnumerator = self::makePosition(6, 'Community Site Enumerator');
        $adminStaff = self::makePosition(7, 'Admin Staf');

        $hamka = self::makePerson(1, 'Hamka Karepesina, S.Pi, M.Si');
        $sitti = self::makePerson(2, 'Sitti Rokiah Tuankotta, SKP');
        $askar = self::makePerson(3, 'Askar Laitupa, S.Pi');
        $sugiharsono = self::makePerson(4, 'Sugiharsono, S.Pi, ME');
        $saripah = self::makePerson(5, 'Saripah Karepesina, SE');
        $indrawitha = self::makePerson(6, 'Indrawitha Hanafi');
        $samri = self::makePerson(7, 'Samri Abdullah');
        $sarnitaf = self::makePerson(8, 'Sarnitaf Faner');
        $riezka = self::makePerson(9, 'Riezka Rathmi Nasya K');

        $memberships = collect([
            self::makeMembership($period, null, $director, $hamka, 1),
            self::makeMembership($period, null, $treasurer, $sitti, 2),
            self::makeMembership($period, $timProgram, $programManager, $askar, 3),
            self::makeMembership($period, $timProgram, $fisheriesCoordinator, $sugiharsono, 4),
            self::makeMembership($period, $timProgram, $financeOfficer, $saripah, 5),
            self::makeMembership($period, $timProgram, $siteEnumerator, $indrawitha, 6),
            self::makeMembership($period, $timProgram, $siteEnumerator, $samri, 7),
            self::makeMembership($period, $timProgram, $siteEnumerator, $sarnitaf, 8),
            self::makeMembership($period, $timProgram, $adminStaff, $riezka, 9),
        ]);

        $period->setRelation('memberships', $memberships);

        return [
            'periods' => collect([$period]),
            'activePeriod' => $period,
            'memberships' => $memberships,
            'units' => collect([$timProgram]),
        ];
    }

    private static function makePosition(int $id, string $name): Position
    {
        $position = new Position([
            'name' => $name,
            'level' => $id <= 2 ? 1 : 2,
        ]);
        $position->setAttribute('id', $id);

        return $position;
    }

    private static function makePerson(int $id, string $name): Person
    {
        $person = new Person([
            'name' => $name,
            'is_active' => true,
            'consent_at' => null,
        ]);
        $person->setAttribute('id', $id);
        $person->setRelation('photo', null);

        return $person;
    }

    private static function makeMembership(
        OrganizationPeriod $period,
        ?OrganizationUnit $unit,
        Position $position,
        Person $person,
        int $sortOrder
    ): OrganizationMembership {
        $membership = new OrganizationMembership([
            'period_id' => $period->id,
            'unit_id' => $unit?->id,
            'position_id' => $position->id,
            'person_id' => $person->id,
            'sort_order' => $sortOrder,
        ]);
        $membership->setRelation('period', $period);
        $membership->setRelation('unit', $unit);
        $membership->setRelation('position', $position);
        $membership->setRelation('person', $person);

        return $membership;
    }
}
