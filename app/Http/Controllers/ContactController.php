<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * Shows all contacts belonging to the authenticated user with optional search functionality.
     * Validates: Requirements 6.1, 6.2, 6.3, 6.4, 10.1, 10.2, 10.3, 10.5, 10.6
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        
        $contacts = Contact::where('user_id', auth()->id())
            ->search($search)
            ->orderBy('name')
            ->paginate(15);
        
        return view('contacts.index', compact('contacts', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     * 
     * Displays the contact creation form.
     * Validates: Requirement 5.1
     */
    public function create(): View
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created resource in storage.
     * 
     * Creates a new contact for the authenticated user.
     * Validates: Requirements 5.3, 5.4, 5.5, 5.6, 15
     */
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        auth()->user()->contacts()->create($validated);
        
        return redirect()->route('contacts.index')
            ->with('success', 'Contact created successfully.');
    }

    /**
     * Display the specified resource.
     * 
     * Shows a single contact with authorization check.
     * Validates: Requirements 7.1, 7.2, 7.3, 7.4
     */
    public function show(Contact $contact): View
    {
        $this->authorize('view', $contact);
        
        return view('contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     * 
     * Displays the edit form with authorization check.
     * Validates: Requirements 8.1, 8.2, 8.3
     */
    public function edit(Contact $contact): View
    {
        $this->authorize('update', $contact);
        
        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     * 
     * Updates an existing contact with authorization check.
     * Validates: Requirements 8.2, 8.3, 8.4, 8.5, 8.6, 15
     */
    public function update(UpdateContactRequest $request, Contact $contact): RedirectResponse
    {
        $this->authorize('update', $contact);
        
        $validated = $request->validated();
        
        $contact->update($validated);
        
        return redirect()->route('contacts.show', $contact)
            ->with('success', 'Contact updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     * 
     * Deletes a contact with authorization check.
     * Validates: Requirements 9.1, 9.2, 9.3, 9.4
     */
    public function destroy(Contact $contact): RedirectResponse
    {
        $this->authorize('delete', $contact);
        
        $contact->delete();
        
        return redirect()->route('contacts.index')
            ->with('success', 'Contact deleted successfully.');
    }
}
