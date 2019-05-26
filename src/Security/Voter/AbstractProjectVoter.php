<?php

namespace App\Security\Voter;

use Symfony\Component\Security\Core\Authorization\Voter\Voter;

abstract class AbstractProjectVoter extends Voter
{
    const ACTION_SOURCES = 'sources';
    const ACTION_EXECUTION = 'execution';
    const ACTION_DOCUMENTATION = 'documentation';
    const ACTION_OPTIONS = 'options';
    const ACTION_DOWNLOAD = 'download';
}
