<?php

namespace App\Livewire\Admin;

use App\Models\CmsPage;
use App\Models\EmailTemplate;
use Livewire\Component;

class CmsManager extends Component
{
    public $activeTab = 'pages'; // 'pages' or 'emails'

    // Form inputs for CmsPage
    public $pageId;
    public $pageTitle;
    public $pageSlug;
    public $pageContent;
    public $pageIsPublished = false;

    // Form inputs for EmailTemplate
    public $emailId;
    public $emailSubject;
    public $emailSlug;
    public $emailHtmlBody;
    public $emailVariables = '';
    public $emailIsActive = false;

    public $showPageModal = false;
    public $showEmailModal = false;

    public function mount()
    {
        if (!auth()->user()->hasRole('super-admin')) {
            abort(403, 'Unauthorized action.');
        }
    }

    public function rules()
    {
        if ($this->showPageModal) {
            return [
                'pageTitle' => 'required|string|max:255',
                'pageSlug' => 'required|string|max:255|unique:cms_pages,slug,' . $this->pageId,
                'pageContent' => 'required|string',
                'pageIsPublished' => 'boolean',
            ];
        }

        if ($this->showEmailModal) {
            return [
                'emailSubject' => 'required|string|max:255',
                'emailSlug' => 'required|string|max:255|unique:email_templates,slug,' . $this->emailId,
                'emailHtmlBody' => 'required|string',
                'emailIsActive' => 'boolean',
            ];
        }

        return [];
    }

    // --- Pages Functions ---
    public function openPageModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['pageId', 'pageTitle', 'pageSlug', 'pageContent', 'pageIsPublished']);
        
        if ($id) {
            $page = CmsPage::findOrFail($id);
            $this->pageId = $page->id;
            $this->pageTitle = $page->title;
            $this->pageSlug = $page->slug;
            $this->pageContent = $page->content;
            $this->pageIsPublished = $page->is_published;
        }
        
        $this->showPageModal = true;
    }

    public function savePage()
    {
        $this->validate();

        CmsPage::updateOrCreate(
            ['id' => $this->pageId],
            [
                'title' => $this->pageTitle,
                'slug' => $this->pageSlug,
                'content' => $this->pageContent,
                'is_published' => $this->pageIsPublished,
                'last_edited_by' => auth()->id(),
            ]
        );

        $this->showPageModal = false;
        session()->flash('success', 'CMS Page saved successfully.');
    }

    public function deletePage($id)
    {
        CmsPage::findOrFail($id)->delete();
        session()->flash('success', 'CMS Page deleted successfully.');
    }

    // --- Emails Functions ---
    public function openEmailModal($id = null)
    {
        $this->resetValidation();
        $this->reset(['emailId', 'emailSubject', 'emailSlug', 'emailHtmlBody', 'emailVariables', 'emailIsActive']);
        
        if ($id) {
            $email = EmailTemplate::findOrFail($id);
            $this->emailId = $email->id;
            $this->emailSubject = $email->subject;
            $this->emailSlug = $email->slug;
            $this->emailHtmlBody = $email->html_body;
            $this->emailVariables = implode(', ', $email->variables ?? []);
            $this->emailIsActive = $email->is_active;
        }
        
        $this->showEmailModal = true;
    }

    public function saveEmail()
    {
        $this->validate();

        $variablesArray = array_map('trim', explode(',', $this->emailVariables));
        $variablesArray = array_filter($variablesArray); // remove empty

        EmailTemplate::updateOrCreate(
            ['id' => $this->emailId],
            [
                'subject' => $this->emailSubject,
                'slug' => $this->emailSlug,
                'html_body' => $this->emailHtmlBody,
                'variables' => $variablesArray,
                'is_active' => $this->emailIsActive,
                'last_edited_by' => auth()->id(),
            ]
        );

        $this->showEmailModal = false;
        session()->flash('success', 'Email Template saved successfully.');
    }

    public function deleteEmail($id)
    {
        EmailTemplate::findOrFail($id)->delete();
        session()->flash('success', 'Email Template deleted successfully.');
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        $pages = CmsPage::with('lastEditedBy')->latest()->get();
        $emails = EmailTemplate::with('lastEditedBy')->latest()->get();

        return view('livewire.admin.cms-manager', [
            'pages' => $pages,
            'emails' => $emails,
        ])->layout('layouts.admin');
    }
}
