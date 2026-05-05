<?php

namespace App\Http\Controllers;

use App\Domain\Dtos\Contacts\CreateContactDto;
use App\Domain\Dtos\Contacts\UpdateContactDto;
use App\Http\Requests\Contact\ContactRequest;
use App\Domain\Services\ContactService;
use Illuminate\Http\Request;
use App\Domain\Exceptions\BaseDomainException;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $contactService
    )
    {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $contacts = $this->contactService
            ->findMany($request->input('query') ?? '');

        return view('contacts.index', [
            'contacts' => $contacts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contacts.form', [
            'operation' => 'create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest  $request)
    {
        $contactData = new CreateContactDto(
            name: $request->input('name'),
            email: $request->input('email'),
            contact: $request->input('contact')
        );

        $this->contactService
            ->create($contactData);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $contactId)
    {
        $contact = $this->contactService
            ->findOneOrFail($contactId);

        return view('contacts.view', [
            'contact' => $contact
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $contactId)
    {
        $contact = $this->contactService
            ->findOneOrFail($contactId);

        return view('contacts.form', [
            'operation' => 'edit',
            'contact' => $contact
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactRequest $request, int $contactId)
    {
        $contactToUpdate = $this->contactService
            ->findOneOrFail($contactId);

        $contactData = new UpdateContactDto(
            name: $request->input('name'),
            email: $request->input('email'),
            contact: $request->input('contact')
        );

        $this->contactService
            ->save($contactToUpdate, $contactData);

        return redirect()
            ->route('contacts.index')
            ->withMessage('success', 'Contact updated successfully.');
    }

    /**
     * Returns a view to confirm the deletion of the specified resource.
     * 
     * @param int $contactId
     * @return \Illuminate\View\View
     */
    public function delete(int $contactId)
    {
        $contact = $this->contactService
            ->findOneOrFail($contactId);

        return view('contacts.delete', [
            'contact' => $contact
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $contactId)
    {
        $contact = $this->contactService
            ->findOneOrFail($contactId);

        $this->contactService
            ->delete($contact);

        return redirect()
            ->route('contacts.index')
            ->withMessage('success', 'Contact deleted successfully.');
    }
}
