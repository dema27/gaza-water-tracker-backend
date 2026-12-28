<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    private function pending(string $model)
    {
        return $model::whereNull('approved_at')->whereNull('rejected_at');
    }

    private function both(?string $text): array
    {
        return ['en' => $text ?? '', 'ar' => $text ?? ''];
    }

    public function index()
    {
        $orgs = $this->pending(Organization::class)->get()->map(fn ($o) => [
            'id' => 'org-'.$o->id, 'kind' => 'organization', 'name' => $this->both($o->name),
            'orgType' => $o->type, 'requestedAt' => $o->created_at->toIso8601ZuluString(),
        ]);
        $users = $this->pending(User::class)->with('organization')->get()->map(fn ($u) => [
            'id' => 'user-'.$u->id, 'kind' => 'user', 'name' => $this->both($u->name),
            'role' => $u->role, 'organization' => $this->both($u->organization?->name),
            'requestedAt' => $u->created_at->toIso8601ZuluString(),
        ]);

        return $orgs->concat($users)->values();
    }

    public function decide(Request $request, string $id)
    {
        $decision = $request->validate(['decision' => ['required', 'in:approved,rejected']])['decision'];
        [$kind, $number] = array_pad(explode('-', $id, 2), 2, 0);
        $model = $kind === 'org' ? Organization::class : User::class;
        $item = $this->pending($model)->findOrFail((int) $number);

        $item->forceFill([$decision.'_at' => now()])->save();
        AuditLog::forceCreate([
            'user_id' => $request->user()->id, 'action' => 'approval.'.$decision,
            'target_type' => $kind, 'target_id' => (string) $item->id,
            'details' => ['target' => $this->both($item->name)], 'created_at' => now(),
        ]);

        return ['id' => $id, 'decision' => $decision];
    }
}
