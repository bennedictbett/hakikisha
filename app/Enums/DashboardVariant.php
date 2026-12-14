<?php

namespace App\Enums;

enum DashboardVariant: string
{
    case Executive = 'executive';
    case Technology = 'technology';
    case HumanResource = 'human-resource';
    case Regional = 'regional';
    case RegionalCollections = 'regional-collections';
    case Branch = 'branch';
    case Officer = 'officer';
    case CollectionsOfficer = 'collections-officer';
    case Agent = 'agent';
}
