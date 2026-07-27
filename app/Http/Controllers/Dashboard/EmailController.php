<?php

// namespace App\Http\Controllers\Dashboard;

// use Carbon\Carbon;
// use App\Models\User;
// use App\Models\CustomEmail;
// use App\Models\EmailTemplate;
// use Illuminate\Http\Request;
// use App\Jobs\SendCustomEmailJob;
// use Illuminate\Support\Facades\Log;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Storage;
// use Symfony\Component\HttpFoundation\StreamedResponse;

// class EmailController extends Controller
// {
//     public function index(Request $request)
//     {
//         $query = CustomEmail::with('recipients')
//             ->where('sender_id', auth()->id())
//             ->orderBy('created_at', 'desc');

//         // Add filters
//         if ($request->filled('status')) {
//             $query->where('status', $request->status);
//         }

//         if ($request->filled('date_from')) {
//             $query->whereDate('created_at', '>=', $request->date_from);
//         }

//         if ($request->filled('date_to')) {
//             $query->whereDate('created_at', '<=', $request->date_to);
//         }

//         if ($request->filled('search')) {
//             $query->where(function($q) use ($request) {
//                 $q->where('subject', 'like', '%' . $request->search . '%')
//                 ->orWhere('body', 'like', '%' . $request->search . '%');
//             });
//         }

//         $emails = $query->paginate(15);

//         // Set breadcrumbs for the view
//         $breadcrumbs = [
//             ['title' => 'Emails', 'url' => null]
//         ];

//         return view('dashboard.emails.index', compact('emails', 'breadcrumbs'));
//     }

//     public function show($id)
//     {
//         $email = CustomEmail::with(['recipients', 'sender'])
//             ->where('sender_id', auth()->id())
//             ->findOrFail($id);

//         return view('dashboard.emails.show', compact('email'));
//     }

//     public function create(Request $request)
//     {
//         $users = User::select('id', 'name', 'email')
//             ->where('is_active', true)
//             ->where('id', '!=', auth()->id())
//             ->orderBy('name')
//             ->get();

//         // Check if duplicating an existing email
//         $duplicateEmail = null;
//         if ($request->filled('duplicate')) {
//             $duplicateEmail = CustomEmail::where('sender_id', auth()->id())
//                 ->findOrFail($request->duplicate);
//         }

//         return view('dashboard.emails.create', compact('users', 'duplicateEmail'));
//     }

//     public function edit($id)
//     {
//         $email = CustomEmail::where('sender_id', auth()->id())
//             ->where('status', 'draft')
//             ->findOrFail($id);

//         $users = User::select('id', 'name', 'email')
//             ->where('is_active', true)
//             ->where('id', '!=', auth()->id())
//             ->orderBy('name')
//             ->get();

//         return view('dashboard.emails.edit', compact('email', 'users'));
//     }

//     public function update(Request $request, $id)
//     {
//         $email = CustomEmail::findOrFail($id);
//         Log::debug($request->all());

//         try {
//             $validated = $request->validate([
//                 'subject' => 'required|string|max:255',
//                 'body' => 'required|string',
//                 'recipient_type' => 'required|in:single,multiple,all',
//                 'single_recipient' => 'required_if:recipient_type,single|nullable|exists:users,id',
//                 'multiple_recipients' => 'required_if:recipient_type,multiple|nullable|array',
//                 'multiple_recipients.*' => 'exists:users,id',
//                 'custom_email' => 'nullable|email',
//                 'priority' => 'nullable|in:normal,high,low',
//                 'schedule_email' => 'nullable',
//                 'schedule_date' => 'nullable|required_if:schedule_email,1|date|after:' . now()->addMinutes(5),
//                 'send_copy' => 'nullable|boolean',
//                 'attachments' => 'nullable|array|max:5',
//                 'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif',
//                 'keep_attachments' => 'nullable|array'
//             ]);

//             // Handle existing attachments
//             $existingAttachments = $email->attachments ?? [];
//             $keepIndices = $request->input('keep_attachments', []);
            
//             // Filter to keep only selected attachments
//             $attachmentPaths = [];
//             foreach ($keepIndices as $index) {
//                 if (isset($existingAttachments[$index])) {
//                     $attachmentPaths[] = $existingAttachments[$index];
//                 }
//             }

//             // Handle new file attachments
//             if ($request->hasFile('attachments')) {
//                 foreach ($request->file('attachments') as $file) {
//                     $path = $file->store('email_attachments', 'private');
//                     $attachmentPaths[] = [
//                         'path' => $path,
//                         'name' => $file->getClientOriginalName(),
//                         'mime' => $file->getMimeType()
//                     ];
//                 }
//             }

//             $recipients = $this->getEmailRecipients($request);

//             // Determine status
//             $status = 'draft';
//             if ($request->boolean('schedule_email') && $request->filled('schedule_date')) {
//                 $status = 'scheduled';
//             }

//             $email->update([
//                 'subject' => $request->subject,
//                 'body' => $request->body,
//                 'priority' => $request->priority ?? 'normal',
//                 'recipient_type' => $request->recipient_type,
//                 'recipient_count' => count($recipients),
//                 'attachments' => $attachmentPaths,
//                 'scheduled_at' => $request->boolean('schedule_email') ? Carbon::parse($request->schedule_date) : null,
//                 'status' => $status,
//                 'send_copy_to_sender' => $request->boolean('send_copy', false)
//             ]);

//             // Update recipients
//             $email->recipients()->delete();
//             foreach ($recipients as $recipient) {
//                 $email->recipients()->create([
//                     'email' => $recipient['email'],
//                     'name' => $recipient['name'],
//                     'user_id' => $recipient['user_id'] ?? null
//                 ]);
//             }

//             return redirect()->route('dashboard.emails.index')
//                 ->with('success', __('Email draft updated successfully'));

//         } catch (\Illuminate\Validation\ValidationException $e) {
//             return back()
//                 ->withErrors($e->errors())
//                 ->withInput()
//                 ->with('error', __('Please fix the validation errors'));
//         } catch (\Exception $e) {
//             Log::error('Email update failed: ' . $e->getMessage());
            
//             return back()
//                 ->withInput()
//                 ->with('error', __('Failed to update email: ') . $e->getMessage());
//         }
//     }

//     /**
//      * Get list of users for email recipients
//      */
//     public function getUsersList()
//     {
//         try {
//             $users = User::select('id', 'name', 'email')
//                 ->where('is_active', true)
//                 ->where('id', '!=', auth()->id())
//                 ->orderBy('name')
//                 ->get();

//             return response()->json([
//                 'success' => true,
//                 'users' => $users
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Error loading users list: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to load users'
//             ], 500);
//         }
//     }

//     /**
//      * Send custom email - MAIN SEND METHOD 
//      */
//     public function sendEmail(Request $request)
//     {

//         try {
//             // Step 1: Validation
//             Log::info('Starting email send process', [
//                 'user_id' => auth()->id(),
//                 'recipient_type' => $request->recipient_type,
//                 'has_files' => $request->hasFile('attachments')
//             ]);
            
//             $validationRules = [
//                 'recipient_type' => 'required|in:single,multiple,all',
//                 'single_recipient' => 'required_if:recipient_type,single|exists:users,id',
//                 'multiple_recipients' => 'required_if:recipient_type,multiple|array',
//                 'multiple_recipients.*' => 'exists:users,id',
//                 'custom_email' => 'nullable|email',
//                 'subject' => 'required|string|max:255',
//                 'body' => 'required|string',
//                 'priority' => 'nullable|in:normal,high,low',
//                 'schedule_email' => 'nullable|boolean',
//                 'schedule_date' => 'nullable|required_if:schedule_email,1|date|after:' . now()->addMinutes(5),
//                 'send_copy' => 'nullable|boolean',
//                 'is_draft' => 'nullable|boolean',
//                 'attachments' => 'nullable|array|max:5',
//                 'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif'
//             ];

//             $validatedData = $request->validate($validationRules);

//             Log::info('Validation passed', ['validated_keys' => array_keys($validatedData)]);
            
//         } catch (\Illuminate\Validation\ValidationException $e) {
//             Log::error('Validation failed', [
//                 'errors' => $e->errors(),
//                 'request_data' => $request->except(['attachments'])
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Validation failed',
//                 'errors' => $e->errors()
//             ], 422);
//         }

//         try {
//             // Step 2: Get recipients
//             $recipients = $this->getEmailRecipients($request);
            
//             if (empty($recipients)) {
//                 Log::warning('No recipients found');
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'No recipients found'
//                 ], 400);
//             }

//             // Step 3: Handle file attachments
//             $attachmentPaths = [];
//             if ($request->hasFile('attachments')) {
//                 Log::info('Files detected', ['file_count' => count($request->file('attachments'))]);
                
//                 foreach ($request->file('attachments') as $file) {
//                     $path = $file->store('email_attachments', 'private');
//                     $attachmentPaths[] = [
//                         'path' => $path,
//                         'name' => $file->getClientOriginalName(),
//                         'mime' => $file->getMimeType()
//                     ];
//                 }
//             }

//             // Step 4: Determine status
//             $status = 'pending'; // default
//             if ($request->is_draft) {
//                 $status = 'draft';
//             } elseif ($request->schedule_email) {
//                 $status = 'scheduled';
//             }

//             // Step 5: Create email record
            
//             $emailData = [
//                 'sender_id' => auth()->id(),
//                 'subject' => $request->subject,
//                 'body' => $request->body,
//                 'priority' => $request->priority ?? 'normal',
//                 'recipient_type' => $request->recipient_type,
//                 'recipient_count' => count($recipients),
//                 'attachments' => $attachmentPaths,
//                 'scheduled_at' => $request->schedule_email ? Carbon::parse($request->schedule_date) : null,
//                 'status' => $status,
//                 'send_copy_to_sender' => $request->send_copy ?? false
//             ];

//             $email = CustomEmail::create($emailData);

//             // Step 6: Store recipients
//             foreach ($recipients as $index => $recipient) {
//                 $recipientData = [
//                     'email' => $recipient['email'],
//                     'name' => $recipient['name'],
//                     'user_id' => $recipient['user_id'] ?? null
//                 ];
                
//                 $email->recipients()->create($recipientData);
//             }

//             // Step 7: Handle email sending/scheduling
            
//             if ($request->is_draft) {
//                 $message = 'Email saved as draft successfully';
//             } elseif ($request->schedule_email) {
//                 // Schedule the email job
//                 $scheduleTime = Carbon::parse($request->schedule_date);
                
//                 dispatch(new SendCustomEmailJob($email))->delay($scheduleTime);
//                 $message = 'Email scheduled successfully for ' . $scheduleTime->format('M d, Y H:i');
//             } else {
//                 // Send immediately
//                 dispatch(new SendCustomEmailJob($email));
//                 $message = 'Email queued for sending to ' . count($recipients) . ' recipient(s)';
//             }

//             return response()->json([
//                 'success' => true,
//                 'message' => $message,
//                 'email_id' => $email->id,
//                 'debug_info' => [
//                     'status' => $status,
//                     'recipients' => count($recipients),
//                     'has_attachments' => !empty($attachmentPaths),
//                     'is_scheduled' => $request->schedule_email ? true : false,
//                     'schedule_time' => $request->schedule_email ? $request->schedule_date : null
//                 ]
//             ]);

//         } catch (\Exception $e) {
//             Log::error('Email sending failed with exception', [
//                 'error_message' => $e->getMessage(),
//                 'error_trace' => $e->getTraceAsString(),
//                 'user_id' => auth()->id(),
//                 'request_data' => $request->except(['attachments'])
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to send email: ' . $e->getMessage(),
//                 'debug_info' => [
//                     'error_type' => get_class($e),
//                     'error_line' => $e->getLine(),
//                     'error_file' => basename($e->getFile())
//                 ]
//             ], 500);
//         }
//     }

//     /**
//      * Get email recipients based on type
//      */

//     private function getEmailRecipients(Request $request)
//     {
        
//         $recipients = [];

//         try {
//             switch ($request->recipient_type) {
//                 case 'single':
//                     $user = User::find($request->single_recipient);
//                     if ($user) {
//                         $recipients[] = [
//                             'email' => $user->email,
//                             'name' => $user->name,
//                             'user_id' => $user->id
//                         ];
//                     }
//                     break;

//                 case 'multiple':
//                     $userIds = $request->multiple_recipients ?? [];                 
                    
//                     $users = User::whereIn('id', $userIds)->get();
//                     foreach ($users as $user) {
//                         $recipients[] = [
//                             'email' => $user->email,
//                             'name' => $user->name,
//                             'user_id' => $user->id
//                         ];
//                     }
//                     break;

//                 case 'all':
//                     $users = User::where('is_active', true)
//                                 ->where('id', '!=', auth()->id())
//                                 ->get();
                    
//                     foreach ($users as $user) {
//                         $recipients[] = [
//                             'email' => $user->email,
//                             'name' => $user->name,
//                             'user_id' => $user->id
//                         ];
//                     }
//                     break;
//             }

//             // Add custom email if provided
//             if ($request->custom_email) {
//                 $recipients[] = [
//                     'email' => $request->custom_email,
//                     'name' => 'Custom Recipient',
//                     'user_id' => null
//                 ];
//             }
            
//         } catch (\Exception $e) {
//             Log::error('Error getting recipients', [
//                 'error' => $e->getMessage(),
//                 'recipient_type' => $request->recipient_type
//             ]);
//             throw $e;
//         }

//         return $recipients;
//     }


//     /**
//      * Get email statistics
//      */
//     public function getEmailStats()
//     {
//         try {
//             $userId = auth()->id();
            
//             $stats = [
//                 'total_sent' => CustomEmail::where('sender_id', $userId)->count(),
//                 'delivered' => CustomEmail::where('sender_id', $userId)->where('status', 'sent')->count(),
//                 'scheduled' => CustomEmail::where('sender_id', $userId)->where('status', 'scheduled')->count(),
//                 'failed' => CustomEmail::where('sender_id', $userId)->where('status', 'failed')->count(),
//             ];

//             return response()->json([
//                 'success' => true,
//                 'stats' => $stats
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Error loading email stats: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to load statistics'
//             ], 500);
//         }
//     }

//     /**
//      * Get recent emails with pagination and filtering
//      */
//     public function getRecentEmails(Request $request)
//     {
//         try {
//             $query = CustomEmail::where('sender_id', auth()->id())
//                 ->with('recipients')
//                 ->orderBy('created_at', 'desc');

//             // Apply filters
//             if ($request->filled('status')) {
//                 $query->where('status', $request->status);
//             }

//             if ($request->filled('date_range')) {
//                 [$start, $end] = explode(' - ', $request->date_range);
//                 $startDate = Carbon::createFromFormat('m/d/Y', $start)->startOfDay();
//                 $endDate = Carbon::createFromFormat('m/d/Y', $end)->endOfDay();
//                 $query->whereBetween('created_at', [$startDate, $endDate]);
//             }

//             if ($request->filled('search')) {
//                 $query->where(function($q) use ($request) {
//                     $q->where('subject', 'like', '%' . $request->search . '%')
//                     ->orWhere('body', 'like', '%' . $request->search . '%');
//                 });
//             }

//             $perPage = $request->input('per_page', 10);
//             $emails = $query->paginate($perPage);

//             $mappedEmails = $emails->map(function ($email) {
//                 return [
//                     'id' => $email->id,
//                     'subject' => $email->subject,
//                     'recipient_count' => $email->recipient_count,
//                     'status' => $email->status,
//                     'priority' => $email->priority ?? 'normal',
//                     'sent_at' => $email->sent_at,
//                     'created_at' => $email->created_at,
//                     'scheduled_at' => $email->scheduled_at
//                 ];
//             });

//             return response()->json([
//                 'success' => true,
//                 'emails' => $mappedEmails,
//                 'pagination' => [
//                     'current_page' => $emails->currentPage(),
//                     'last_page' => $emails->lastPage(),
//                     'total' => $emails->total(),
//                     'per_page' => $emails->perPage()
//                 ]
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Error fetching recent emails: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to load recent emails'
//             ], 500);
//         }
//     }

//     /**
//      * Cancel scheduled email
//      */
//     public function cancelScheduledEmail($id)
//     {
//         try {
//             $email = CustomEmail::where('id', $id)
//                 ->where('sender_id', auth()->id())
//                 ->where('status', 'scheduled')
//                 ->first();

//             if (!$email) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Scheduled email not found or not eligible for cancellation'
//                 ], 404);
//             }

//             $email->update(['status' => 'cancelled']);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Scheduled email cancelled successfully'
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Error cancelling email: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to cancel email'
//             ], 500);
//         }
//     }

//     /**
//      * Get email details
//      */
//     public function getEmailDetails($id)
//     {
//         try {
//             $email = CustomEmail::with('recipients')
//                 ->where('id', $id)
//                 ->where('sender_id', auth()->id())
//                 ->first();

//             if (!$email) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Email not found'
//                 ], 404);
//             }

//             return response()->json([
//                 'success' => true,
//                 'email' => $email
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Error loading email details: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to load email details'
//             ], 500);
//         }
//     }

//     /**
//      * Resend failed email
//      */
//     public function resendEmail($id)
//     {
//         try {
//             $email = CustomEmail::where('sender_id', auth()->id())
//                 ->where('status', 'failed')
//                 ->findOrFail($id);

//             $email->update(['status' => 'pending']);
//             dispatch(new SendCustomEmailJob($email));

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Email queued for resending'
//             ]);
//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Email not found or not eligible for resending'
//             ], 404);
//         } catch (\Exception $e) {
//             Log::error('Error resending email: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to resend email'
//             ], 500);
//         }
//     }

//     /**
//      * Delete email
//      */
//     public function destroy($id)
//     {
//         try {
//             $email = CustomEmail::where('sender_id', auth()->id())
//                 ->findOrFail($id);

//             // Can only delete drafts or failed emails
//             if (!in_array($email->status, ['draft', 'failed', 'cancelled'])) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Cannot delete this email. Only drafts, failed, or cancelled emails can be deleted.'
//                 ], 400);
//             }

//             $email->delete();

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Email deleted successfully'
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Error deleting email: ' . $e->getMessage());
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to delete email'
//             ], 500);
//         }
//     }

//     /**
//      * Download email attachment
//      */
//     public function downloadAttachment($emailId, $attachmentIndex)
//     {
//         $email = CustomEmail::where('sender_id', auth()->id())
//             ->findOrFail($emailId);

//         if (!$email->attachments || !isset($email->attachments[$attachmentIndex])) {
//             abort(404, 'Attachment not found');
//         }

//         $attachment = $email->attachments[$attachmentIndex];
//         $filePath = storage_path('app/private/' . $attachment['path']);

//         if (!file_exists($filePath)) {
//             abort(404, 'File not found');
//         }

//         return response()->download($filePath, $attachment['name']);
//     }

//     /**
//      * Export email report
//      */
//     public function exportReport($emailId)
//     {
//         $email = CustomEmail::with('recipients')
//             ->where('sender_id', auth()->id())
//             ->findOrFail($emailId);

//         $headers = [
//             'Content-Type' => 'text/csv',
//             'Content-Disposition' => 'attachment; filename="email-' . $emailId . '-report.csv"',
//         ];

//         $callback = function() use ($email) {
//             $file = fopen('php://output', 'w');
            
//             // CSV headers
//             fputcsv($file, ['Email Subject', 'Recipient Name', 'Recipient Email', 'Status', 'Sent At', 'Error Message']);
            
//             // Data rows
//             foreach ($email->recipients as $recipient) {
//                 fputcsv($file, [
//                     $email->subject,
//                     $recipient->name,
//                     $recipient->email,
//                     $recipient->status ?? 'pending',
//                     $recipient->sent_at ? $recipient->sent_at->format('Y-m-d H:i:s') : '',
//                     $recipient->error_message ?? ''
//                 ]);
//             }
            
//             fclose($file);
//         };

//         return response()->stream($callback, 200, $headers);
//     }
// }




namespace App\Http\Controllers\Dashboard;

use Carbon\Carbon;
use App\Models\User;
use App\Models\CustomEmail;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use App\Jobs\SendCustomEmailJob;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmailController extends Controller
{

    public static function middleware(): array
    {
        return [
            
        ];
    }

    public function index(Request $request)
    {
        $query = CustomEmail::with('recipients')
            ->where('sender_id', auth()->id())
            ->orderBy('created_at', 'desc');

        // Add filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->search . '%')
                ->orWhere('body', 'like', '%' . $request->search . '%');
            });
        }

        $emails = $query->paginate(15);

        // Set breadcrumbs for the view
        $breadcrumbs = [
            ['title' => __('dashboard.emails.controller.emails'), 'url' => null]
        ];

        return view('dashboard.emails.index', compact('emails', 'breadcrumbs'));
    }

    public function show($id)
    {
        $email = CustomEmail::with(['recipients', 'sender'])
            ->where('sender_id', auth()->id())
            ->findOrFail($id);

        return view('dashboard.emails.show', compact('email'));
    }

    public function create(Request $request)
    {
        $users = User::select('id', 'name', 'email')
            ->where('is_active', true)
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        // Check if duplicating an existing email
        $duplicateEmail = null;
        if ($request->filled('duplicate')) {
            $duplicateEmail = CustomEmail::where('sender_id', auth()->id())
                ->findOrFail($request->duplicate);
        }

        return view('dashboard.emails.create', compact('users', 'duplicateEmail'));
    }

    public function edit($id)
    {
        $email = CustomEmail::where('sender_id', auth()->id())
            ->where('status', 'draft')
            ->findOrFail($id);

        $users = User::select('id', 'name', 'email')
            ->where('is_active', true)
            ->where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        return view('dashboard.emails.edit', compact('email', 'users'));
    }

    public function update(Request $request, $id)
    {
        $email = CustomEmail::findOrFail($id);
        Log::debug($request->all());

        try {
            $validated = $request->validate([
                'subject' => 'required|string|max:255',
                'body' => 'required|string',
                'recipient_type' => 'required|in:single,multiple,all',
                'single_recipient' => 'required_if:recipient_type,single|nullable|exists:users,id',
                'multiple_recipients' => 'required_if:recipient_type,multiple|nullable|array',
                'multiple_recipients.*' => 'exists:users,id',
                'custom_email' => 'nullable|email',
                'priority' => 'nullable|in:normal,high,low',
                'schedule_email' => 'nullable',
                'schedule_date' => 'nullable|required_if:schedule_email,1|date|after:' . now()->addMinutes(5),
                'send_copy' => 'nullable|boolean',
                'attachments' => 'nullable|array|max:5',
                'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif',
                'keep_attachments' => 'nullable|array'
            ]);

            // Handle existing attachments
            $existingAttachments = $email->attachments ?? [];
            $keepIndices = $request->input('keep_attachments', []);
            
            // Filter to keep only selected attachments
            $attachmentPaths = [];
            foreach ($keepIndices as $index) {
                if (isset($existingAttachments[$index])) {
                    $attachmentPaths[] = $existingAttachments[$index];
                }
            }

            // Handle new file attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('email_attachments', 'private');
                    $attachmentPaths[] = [
                        'path' => $path,
                        'name' => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType()
                    ];
                }
            }

            $recipients = $this->getEmailRecipients($request);

            // Determine status
            $status = 'draft';
            if ($request->boolean('schedule_email') && $request->filled('schedule_date')) {
                $status = 'scheduled';
            }

            $email->update([
                'subject' => $request->subject,
                'body' => $request->body,
                'priority' => $request->priority ?? 'normal',
                'recipient_type' => $request->recipient_type,
                'recipient_count' => count($recipients),
                'attachments' => $attachmentPaths,
                'scheduled_at' => $request->boolean('schedule_email') ? Carbon::parse($request->schedule_date) : null,
                'status' => $status,
                'send_copy_to_sender' => $request->boolean('send_copy', false)
            ]);

            // Update recipients
            $email->recipients()->delete();
            foreach ($recipients as $recipient) {
                $email->recipients()->create([
                    'email' => $recipient['email'],
                    'name' => $recipient['name'],
                    'user_id' => $recipient['user_id'] ?? null
                ]);
            }

            return redirect()->route('dashboard.emails.index')
                ->with('success', __('dashboard.emails.controller.email_draft_updated_success'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', __('dashboard.emails.controller.validation_errors'));
        } catch (\Exception $e) {
            Log::error('Email update failed: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', __('dashboard.emails.controller.email_update_failed', ['error' => $e->getMessage()]));
        }
    }

    public function getUsersList()
    {
        try {
            $users = User::select('id', 'name', 'email')
                ->where('is_active', true)
                ->where('id', '!=', auth()->id())
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'users' => $users
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading users list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.users_list_failed')
            ], 500);
        }
    }

    public function sendEmail(Request $request)
    {
        try {
            // Step 1: Validation
            Log::info('Starting email send process', [
                'user_id' => auth()->id(),
                'recipient_type' => $request->recipient_type,
                'has_files' => $request->hasFile('attachments')
            ]);
            
            $validationRules = [
                'recipient_type' => 'required|in:single,multiple,all',
                'single_recipient' => 'required_if:recipient_type,single|exists:users,id',
                'multiple_recipients' => 'required_if:recipient_type,multiple|array',
                'multiple_recipients.*' => 'exists:users,id',
                'custom_email' => 'nullable|email',
                'subject' => 'required|string|max:255',
                'body' => 'required|string',
                'priority' => 'nullable|in:normal,high,low',
                'schedule_email' => 'nullable|boolean',
                'schedule_date' => 'nullable|required_if:schedule_email,1|date|after:' . now()->addMinutes(5),
                'send_copy' => 'nullable|boolean',
                'is_draft' => 'nullable|boolean',
                'attachments' => 'nullable|array|max:5',
                'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif'
            ];

            $validatedData = $request->validate($validationRules);

            Log::info('Validation passed', ['validated_keys' => array_keys($validatedData)]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->except(['attachments'])
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.validation_failed'),
                'errors' => $e->errors()
            ], 422);
        }

        try {
            // Step 2: Get recipients
            $recipients = $this->getEmailRecipients($request);
            
            if (empty($recipients)) {
                Log::warning('No recipients found');
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.controller.no_recipients_found')
                ], 400);
            }

            // Step 3: Handle file attachments
            $attachmentPaths = [];
            if ($request->hasFile('attachments')) {
                Log::info('Files detected', ['file_count' => count($request->file('attachments'))]);
                
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('email_attachments', 'private');
                    $attachmentPaths[] = [
                        'path' => $path,
                        'name' => $file->getClientOriginalName(),
                        'mime' => $file->getMimeType()
                    ];
                }
            }

            // Step 4: Determine status
            $status = 'pending'; // default
            if ($request->is_draft) {
                $status = 'draft';
            } elseif ($request->schedule_email) {
                $status = 'scheduled';
            }

            // Step 5: Create email record
            $emailData = [
                'sender_id' => auth()->id(),
                'subject' => $request->subject,
                'body' => $request->body,
                'priority' => $request->priority ?? 'normal',
                'recipient_type' => $request->recipient_type,
                'recipient_count' => count($recipients),
                'attachments' => $attachmentPaths,
                'scheduled_at' => $request->schedule_email ? Carbon::parse($request->schedule_date) : null,
                'status' => $status,
                'send_copy_to_sender' => $request->send_copy ?? false
            ];

            $email = CustomEmail::create($emailData);

            // Step 6: Store recipients
            foreach ($recipients as $index => $recipient) {
                $recipientData = [
                    'email' => $recipient['email'],
                    'name' => $recipient['name'],
                    'user_id' => $recipient['user_id'] ?? null
                ];
                
                $email->recipients()->create($recipientData);
            }

            // Step 7: Handle email sending/scheduling
            if ($request->is_draft) {
                $message = __('dashboard.emails.controller.email_saved_draft_success');
            } elseif ($request->schedule_email) {
                // Schedule the email job
                $scheduleTime = Carbon::parse($request->schedule_date);
                dispatch(new SendCustomEmailJob($email))->delay($scheduleTime);
                $message = __('dashboard.emails.controller.email_scheduled_success', ['date' => $scheduleTime->format('M d, Y H:i')]);
            } else {
                // Send immediately
                dispatch(new SendCustomEmailJob($email));
                $message = __('dashboard.emails.controller.email_queued_sending', ['count' => count($recipients)]);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'email_id' => $email->id,
                'debug_info' => [
                    'status' => $status,
                    'recipients' => count($recipients),
                    'has_attachments' => !empty($attachmentPaths),
                    'is_scheduled' => $request->schedule_email ? true : false,
                    'schedule_time' => $request->schedule_email ? $request->schedule_date : null
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Email sending failed with exception', [
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'request_data' => $request->except(['attachments'])
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.email_sending_failed', ['error' => $e->getMessage()]),
                'debug_info' => [
                    'error_type' => get_class($e),
                    'error_line' => $e->getLine(),
                    'error_file' => basename($e->getFile())
                ]
            ], 500);
        }
    }

    private function getEmailRecipients(Request $request)
    {
        $recipients = [];

        try {
            switch ($request->recipient_type) {
                case 'single':
                    $user = User::find($request->single_recipient);
                    if ($user) {
                        $recipients[] = [
                            'email' => $user->email,
                            'name' => $user->name,
                            'user_id' => $user->id
                        ];
                    }
                    break;

                case 'multiple':
                    $userIds = $request->multiple_recipients ?? [];                 
                    
                    $users = User::whereIn('id', $userIds)->get();
                    foreach ($users as $user) {
                        $recipients[] = [
                            'email' => $user->email,
                            'name' => $user->name,
                            'user_id' => $user->id
                        ];
                    }
                    break;

                case 'all':
                    $users = User::where('is_active', true)
                                ->where('id', '!=', auth()->id())
                                ->get();
                    
                    foreach ($users as $user) {
                        $recipients[] = [
                            'email' => $user->email,
                            'name' => $user->name,
                            'user_id' => $user->id
                        ];
                    }
                    break;
            }

            // Add custom email if provided
            if ($request->custom_email) {
                $recipients[] = [
                    'email' => $request->custom_email,
                    'name' => 'Custom Recipient',
                    'user_id' => null
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('Error getting recipients', [
                'error' => $e->getMessage(),
                'recipient_type' => $request->recipient_type
            ]);
            throw $e;
        }

        return $recipients;
    }

    public function getEmailStats()
    {
        try {
            $userId = auth()->id();
            
            $stats = [
                'total_sent' => CustomEmail::where('sender_id', $userId)->count(),
                'delivered' => CustomEmail::where('sender_id', $userId)->where('status', 'sent')->count(),
                'scheduled' => CustomEmail::where('sender_id', $userId)->where('status', 'scheduled')->count(),
                'failed' => CustomEmail::where('sender_id', $userId)->where('status', 'failed')->count(),
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading email stats: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.email_stats_failed')
            ], 500);
        }
    }

    public function getRecentEmails(Request $request)
    {
        try {
            $query = CustomEmail::where('sender_id', auth()->id())
                ->with('recipients')
                ->orderBy('created_at', 'desc');

            // Apply filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('date_range')) {
                [$start, $end] = explode(' - ', $request->date_range);
                $startDate = Carbon::createFromFormat('m/d/Y', $start)->startOfDay();
                $endDate = Carbon::createFromFormat('m/d/Y', $end)->endOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('subject', 'like', '%' . $request->search . '%')
                    ->orWhere('body', 'like', '%' . $request->search . '%');
                });
            }

            $perPage = $request->input('per_page', 10);
            $emails = $query->paginate($perPage);

            $mappedEmails = $emails->map(function ($email) {
                return [
                    'id' => $email->id,
                    'subject' => $email->subject,
                    'recipient_count' => $email->recipient_count,
                    'status' => $email->status,
                    'priority' => $email->priority ?? 'normal',
                    'sent_at' => $email->sent_at,
                    'created_at' => $email->created_at,
                    'scheduled_at' => $email->scheduled_at
                ];
            });

            return response()->json([
                'success' => true,
                'emails' => $mappedEmails,
                'pagination' => [
                    'current_page' => $emails->currentPage(),
                    'last_page' => $emails->lastPage(),
                    'total' => $emails->total(),
                    'per_page' => $emails->perPage()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching recent emails: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.recent_emails_failed')
            ], 500);
        }
    }

    public function cancelScheduledEmail($id)
    {
        try {
            $email = CustomEmail::where('id', $id)
                ->where('sender_id', auth()->id())
                ->where('status', 'scheduled')
                ->first();

            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.controller.scheduled_email_not_found')
                ], 404);
            }

            $email->update(['status' => 'cancelled']);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.emails.controller.scheduled_email_cancelled_success')
            ]);
        } catch (\Exception $e) {
            Log::error('Error cancelling email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.cancel_email_failed')
            ], 500);
        }
    }

    public function getEmailDetails($id)
    {
        try {
            $email = CustomEmail::with('recipients')
                ->where('id', $id)
                ->where('sender_id', auth()->id())
                ->first();

            if (!$email) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.controller.email_not_found')
                ], 404);
            }

            return response()->json([
                'success' => true,
                'email' => $email
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading email details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.email_details_failed')
            ], 500);
        }
    }

    public function resendEmail($id)
    {
        try {
            $email = CustomEmail::where('sender_id', auth()->id())
                ->where('status', 'failed')
                ->findOrFail($id);

            $email->update(['status' => 'pending']);
            dispatch(new SendCustomEmailJob($email));

            return response()->json([
                'success' => true,
                'message' => __('dashboard.emails.controller.email_queued_resending')
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.email_not_eligible_resend')
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error resending email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.email_resend_failed')
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $email = CustomEmail::where('sender_id', auth()->id())
                ->findOrFail($id);

            // Can only delete drafts or failed emails
            if (!in_array($email->status, ['draft', 'failed', 'cancelled'])) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.controller.cannot_delete_email')
                ], 400);
            }

            $email->delete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.emails.controller.email_deleted_success')
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.controller.delete_email_failed')
            ], 500);
        }
    }

    public function downloadAttachment($emailId, $attachmentIndex)
    {
        $email = CustomEmail::where('sender_id', auth()->id())
            ->findOrFail($emailId);

        if (!$email->attachments || !isset($email->attachments[$attachmentIndex])) {
            abort(404, __('dashboard.emails.controller.attachment_not_found'));
        }

        $attachment = $email->attachments[$attachmentIndex];
        $filePath = storage_path('app/private/' . $attachment['path']);

        if (!file_exists($filePath)) {
            abort(404, __('dashboard.emails.controller.file_not_found'));
        }

        return response()->download($filePath, $attachment['name']);
    }

    public function exportReport($emailId)
    {
        $email = CustomEmail::with('recipients')
            ->where('sender_id', auth()->id())
            ->findOrFail($emailId);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="email-' . $emailId . '-report.csv"',
        ];

        $callback = function() use ($email) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, ['Email Subject', 'Recipient Name', 'Recipient Email', 'Status', 'Sent At', 'Error Message']);
            
            // Data rows
            foreach ($email->recipients as $recipient) {
                fputcsv($file, [
                    $email->subject,
                    $recipient->name,
                    $recipient->email,
                    $recipient->status ?? 'pending',
                    $recipient->sent_at ? $recipient->sent_at->format('Y-m-d H:i:s') : '',
                    $recipient->error_message ?? ''
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}