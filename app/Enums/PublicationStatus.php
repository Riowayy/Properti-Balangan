<?php

namespace App\Enums;

enum PublicationStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case RevisionRequired = 'revision_required';
    case Published = 'published';
}
