<?php

namespace App\Filter;

use App\Entity\Role;
use Doctrine\Common\Collections\Criteria;
use Doctrine\Common\Collections\Expr\Comparison;
use Doctrine\Persistence\ManagerRegistry;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\RequestStack;

class EmployeeFilter
{
    public ?Role $role = null;
    public ?string $search = null;

    public function __construct(RequestStack $requestStack, ManagerRegistry $managerRegistry)
    {
        // Get the current request
        $request = $requestStack->getCurrentRequest();
        if ($request === null) {
            return;
        }

        // Get the roleId parameter from the request
        $roleId = $request->get('roleId');
        if ($roleId !== null) {
            // Set the role filter as the role
            $this->role = $managerRegistry->getRepository(Role::class)->find($roleId);
        }

        // Get the search parameter from the request
        $search = $request->get('search');
        if (!is_null($search) && gettype($search) !== 'string') {
            throw new InvalidArgumentException('Search parameter must be a string or null.');
        }
        // Set the search string
        $this->search = $search;
    }

    public function getCriteria(): Criteria
    {
        $criteria = Criteria::create();
        $criteria->orderBy(['id' => Criteria::DESC]);

        // if role filter is set, add it to the criteria
        if ($this->role !== null) {
            $criteria->andWhere(Criteria::expr()->eq('role', $this->role));
        }

        if ($this->search !== null) {
            $words = array_filter(
                array_map('trim', explode(' ', $this->search)),
                fn ($word) => $word !== ''
            );

            foreach ($words as $word) {
                $criteria->andWhere(
                    Criteria::expr()->contains('name', $word)
                );
            }
        }

        return $criteria;
    }
}