<?php

namespace App\Domains\Contact\ManageContact\Api\Controllers;

use App\Http\Controllers\ApiController;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Domains\Contact\ManageContact\Services\ToggleFavoriteContact;
use Illuminate\Support\Facades\DB;

class ContactController extends ApiController
{
    public function __construct()
    {
        $this->middleware('abilities:read')->only([
            'show',
            'favorites',
        ]);

        $this->middleware('abilities:write')->only([
            'favorite',
            'unfavorite',
            'toggleFavorite',
            'updateNote',
        ]);

        parent::__construct();
    }

    public function index(Request $request)
    {
        $query = Contact::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('nickname', 'like', "%{$search}%");
            });
        }

        // Favorites
        if ($request->favorite == 1) {
            $query->whereIn('id', function ($q) use ($request) {
                $q->select('contact_id')
                    ->from('contact_vault_user')
                    ->where('user_id', $request->user()->id)
                    ->where('is_favorite', true);
            });
        }

        $contacts = $query->paginate($this->getLimitPerPage());

        return ContactResource::collection($contacts);
    }

    public function show(Request $request, string $contactId)
    {
        $contact = Contact::findOrFail($contactId);

        return new ContactResource($contact);
    }

    public function toggleFavorite(Request $request, string $contactId)
    {
        $contact = Contact::findOrFail($contactId);

        $data = [
            'account_id' => $request->user()->account_id,
            'author_id' => $request->user()->id,
            'vault_id' => $contact->vault_id,
            'contact_id' => $contact->id,
        ];

        (new ToggleFavoriteContact())->execute($data);

        $contact->refresh();

        return new ContactResource($contact);
    }

    public function favorite(Request $request, string $contactId)
    {
        $contact = Contact::findOrFail($contactId);

        DB::table('contact_vault_user')->updateOrInsert(
            [
                'contact_id' => $contact->id,
                'vault_id' => $contact->vault_id,
                'user_id' => $request->user()->id,
            ],
            [
                'is_favorite' => true,
                'number_of_views' => 1,
            ]
        );

        return new ContactResource($contact);
    }

    public function unfavorite(Request $request, string $contactId)
    {
        $contact = Contact::findOrFail($contactId);

        DB::table('contact_vault_user')
            ->where('contact_id', $contact->id)
            ->where('vault_id', $contact->vault_id)
            ->where('user_id', $request->user()->id)
            ->update([
                'is_favorite' => false,
            ]);

        return new ContactResource($contact);
    }

    public function updateNote(Request $request, string $contactId)
    {
        $request->validate([
            'personal_note' => 'nullable|string',
        ]);

        $contact = Contact::findOrFail($contactId);

        $contact->update([
            'personal_note' => $request->personal_note,
        ]);

        return new ContactResource($contact);
    }

    public function favorites(Request $request)
    {
        $contacts = Contact::whereIn('id', function ($query) use ($request) {
            $query->select('contact_id')
                ->from('contact_vault_user')
                ->where('user_id', $request->user()->id)
                ->where('is_favorite', true);
        })->paginate($this->getLimitPerPage());

        return ContactResource::collection($contacts);
    }

    public function stats(Request $request)
    {
        $userId = $request->user()->id;

        return response()->json([
            'total_contacts' => Contact::count(),

            'favorite_contacts' => DB::table('contact_vault_user')
                ->where('user_id', $userId)
                ->where('is_favorite', true)
                ->count(),

            'contacts_with_notes' => Contact::whereNotNull('personal_note')->count(),
        ]);
    }
}