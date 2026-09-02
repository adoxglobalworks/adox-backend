<?php

namespace App\Mail;

use App\Models\CareerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CareerApplicationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public CareerApplication $application;

    /**
     * Create a new message instance.
     */
    public function __construct(CareerApplication $application)
    {
        $this->application = $application;
    }

    /**
     * Get the message envelope.
     */
    public function getEnvelope(): Envelope
    {
        $jobTitle = $this->application->career ? $this->application->career->title : 'General Position';
        return new Envelope(
            subject: 'New Job Application: ' . $this->application->full_name . ' for ' . $jobTitle,
        );
    }

    /**
     * Get the message content definition.
     */
    public function getContent(): Content
    {
        return new Content(
            view: 'emails.career_application',
            with: [
                'name'         => $this->application->full_name,
                'email'        => $this->application->email,
                'phone'        => $this->application->phone,
                'cover_letter' => $this->application->cover_letter,
                'linkedin'     => $this->application->linkedin_url,
                'portfolio'    => $this->application->portfolio_url,
                'job_title'    => $this->application->career ? $this->application->career->title : 'Unknown Position',
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if ($this->application->resume) {
            $resumePath = 'resumes/' . $this->application->resume;
            if (Storage::disk('public')->exists($resumePath)) {
                $mimeType = Storage::disk('public')->mimeType($resumePath);
                $ext = pathinfo($this->application->resume, PATHINFO_EXTENSION);
                return [
                    Attachment::fromStorageDisk('public', $resumePath)
                        ->as(str_replace(' ', '_', $this->application->full_name) . '_Resume.' . $ext)
                        ->withMime($mimeType)
                ];
            }
        }
        return [];
    }
}
