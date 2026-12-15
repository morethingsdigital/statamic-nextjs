<?php

namespace Morethingsdigital\StatamicNextjs\Listeners;

use Morethingsdigital\StatamicNextjs\Services\InvalidationGlobalsService;
use Statamic\Events\GlobalVariablesSaved;

class RevalidationTagByGlobalVariablesSaved
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private readonly InvalidationGlobalsService $invalidationService,
    ) {
        //
    }

    /**
     * Handle the event.
     *
     * Since Statamic 6, saving global values in the CP dispatches
     * GlobalVariablesSaved instead of GlobalSetSaved. The variables carry
     * their own site, so the revalidation targets the localization that
     * was actually saved.
     */
    public function handle(GlobalVariablesSaved $event): void
    {
        $variables = $event->variables;

        $this->invalidationService->invalidate(
            selectedSite: $variables->site(),
            globals: $variables->globalSet()
        );
    }
}
