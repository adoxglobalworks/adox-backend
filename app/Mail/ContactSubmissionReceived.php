<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactSubmissionReceived extends Mailable
{
    use Queueable, SerializesModels;

    public ContactSubmission $submission;

    /**
     * Create a new message instance.
     */
    public function __construct(ContactSubmission $submission)
    {
        $this->submission = $submission;
    }

    /**
     * Get the message envelope.
     */
    public function getEnvelope(): Envelope
    {
        $inquiryType = $this->submission->inquiryType ? $this->submission->inquiryType->title : 'General';
        return new Envelope(
            subject: 'New Contact Submission: [' . $inquiryType . '] ' . $this->submission->first_name . ' ' . $this->submission->last_name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function getContent(): Content
    {
        return new Content(
            view: 'emails.contact_submission_admin',
            with: [
                'first_name'        => $this->submission->first_name,
                'last_name'         => $this->submission->last_name,
                'email'             => $this->submission->business_email,
                'phone'             => $this->submission->phone_number,
                'organization'      => $this->submission->organization_name,
                'job_title'         => $this->submission->job_title,
                'inquiry_type'      => $this->submission->inquiryType ? $this->submission->inquiryType->title : 'N/A',
                'country'           => $this->submission->country ? $this->submission->country->name : 'N/A',
                'industry'          => $this->submission->industry ? $this->submission->industry->name : 'N/A',
                'revenue_range'     => $this->submission->annualRevenue ? $this->submission->annualRevenue->name : 'N/A',
                'employee_range'    => $this->submission->employeeRange ? $this->submission->employeeRange->name : 'N/A',
                'message_content'   => $this->submission->message,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
