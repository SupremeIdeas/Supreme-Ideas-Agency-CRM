<?php

namespace App\Services\Agency;

use App\Models\AgencyService;
use App\Models\Project;
use App\Models\ServicePlan;
use App\Models\User;
use App\Models\Workspace;

/**
 * The one place a paid ServicePlan turns into Core Agency OS state (owner
 * decision, 2026-12-15: reuse the existing Phase 3 workspaces/projects
 * tracker for plan purchases rather than a new tracking model). Called from
 * both ServicePurchaseWebhookController and SubscriptionWebhookController on
 * their respective activation events, so the two money paths provision
 * identically. Finds the client's existing Workspace (one client = one
 * workspace holding every project they run with the agency, per Workspace's
 * own docblock) rather than creating a new one per purchase.
 */
class ServicePlanProvisioningService
{
    public function provisionFor(User $client, ServicePlan $plan): Project
    {
        $workspace = Workspace::firstOrCreate(
            ['client_id' => $client->id],
            ['name' => $client->name."'s Workspace"],
        );

        /** @var AgencyService $service */
        $service = $plan->agencyService;

        $project = $workspace->projects()->create([
            'title' => $service->nav_title.' — '.$plan->name,
            'status' => Project::STATUS_PAID,
        ]);

        return $project;
    }
}
