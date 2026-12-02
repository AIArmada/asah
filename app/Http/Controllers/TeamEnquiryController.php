<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeamEnquiryRequest;
use App\Mail\TeamEnquiryReceived;
use App\Models\TeamEnquiry;
use App\Models\TrainingEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class TeamEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $stories = TrainingEvent::query()
            ->select(['id', 'slug', 'title', 'organization', 'summary'])
            ->published()
            ->with(['publishedImages' => fn ($query) => $query->forPublicDisplay()->limit(1)])
            ->orderByDesc('is_featured')
            ->orderByDesc('event_date')
            ->orderBy('id')
            ->take(2)
            ->get();

        $query = $request->query();
        $enquiryId = $query['enquiry'] ?? null;
        $token = $query['token'] ?? null;
        $submitted = $request->session()->get('enquiry_submitted') === true
            || (($query['submitted'] ?? null) === '1'
                && is_string($enquiryId)
                && Str::isUuid($enquiryId)
                && is_string($token)
                && hash_equals(hash_hmac('sha256', $enquiryId, (string) config('app.key')), $token));

        return view('for-teams', compact('stories', 'submitted'))
            ->with('title', 'Team Training | Asah')
            ->with('metaDescription', 'Practical, role-aware AI training for teams. Discuss a session shaped around your organisation, your work and the questions your people are asking.');
    }

    public function store(StoreTeamEnquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $enquiry = TeamEnquiry::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'organisation' => $data['organisation'] ?? null,
            'team_size' => $data['team_size'] ?? null,
            'work_challenge' => $data['work_challenge'],
            'preferred_format' => $data['preferred_format'] ?? null,
            'timing' => $data['timing'] ?? null,
            'consented_at' => now(),
            'source_page' => '/for-teams',
            'status' => 'new',
        ]);

        try {
            Mail::to(config('services.asah.contact_email'))
                ->send(new TeamEnquiryReceived($enquiry));
        } catch (Throwable $exception) {
            report($exception);
        }

        $token = hash_hmac('sha256', (string) $enquiry->getKey(), (string) config('app.key'));

        return redirect()
            ->to(route('for-teams', [
                'submitted' => 1,
                'enquiry' => $enquiry->getKey(),
                'token' => $token,
            ]).'#enquiry')
            ->with('enquiry_submitted', true);
    }
}
