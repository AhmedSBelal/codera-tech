<?php

// namespace App\Http\Controllers\Dashboard;

// use App\Models\EmailTemplate;
// use Illuminate\Support\Facades\Mail;
// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Validation\ValidationException;
// use Illuminate\Support\Facades\DB;

// class EmailTemplateController extends Controller
// {
//     /**
//      * Display a listing of email templates.
//      */
//     public function index(Request $request)
//     {
//         try {
//             $perPage = $request->get('per_page', 10);
//             $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

//             if ($request->wantsJson()) {
//                 $templates = EmailTemplate::where('is_active', true)
//                     ->with(['createdBy:id,name', 'updatedBy:id,name'])
//                     ->orderBy('name')
//                     ->get(['id', 'name', 'subject', 'body', 'created_by', 'updated_by']);

//                 return response()->json([
//                     'success' => true,
//                     'templates' => $templates
//                 ]);
//             }

//             // Build the query
//             $query = EmailTemplate::query()->with(['createdBy:id,name', 'updatedBy:id,name']);

//             // Apply filters
//             if ($request->filled('search')) {
//                 $search = $request->get('search');
//                 $query->where(function($q) use ($search) {
//                     $q->where('name', 'LIKE', "%{$search}%")
//                     ->orWhere('subject', 'LIKE', "%{$search}%")
//                     ->orWhere('body', 'LIKE', "%{$search}%");
//                 });
//             }

//             if ($request->filled('status')) {
//                 $status = $request->get('status');
//                 if ($status === 'active') {
//                     $query->where('is_active', true);
//                 } elseif ($status === 'inactive') {
//                     $query->where('is_active', false);
//                 }
//                 // 'all' doesn't add any condition
//             }

//             if ($request->filled('date_from')) {
//                 $query->whereDate('created_at', '>=', $request->get('date_from'));
//             }

//             if ($request->filled('date_to')) {
//                 $query->whereDate('created_at', '<=', $request->get('date_to'));
//             }

//             // Apply sorting
//             $sortBy = $request->get('sort_by', 'created_at');
//             $sortOrder = $request->get('sort_order', 'desc');
            
//             $allowedSorts = ['name', 'subject', 'created_at', 'updated_at'];
//             if (in_array($sortBy, $allowedSorts)) {
//                 $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
//             } else {
//                 $query->orderBy('created_at', 'desc');
//             }

//             $templates = $query->paginate($perPage)->withQueryString();

//             // Get filter counts for UI
//             $totalCount = EmailTemplate::count();
//             $activeCount = EmailTemplate::where('is_active', true)->count();
//             $inactiveCount = EmailTemplate::where('is_active', false)->count();

//             $filterCounts = [
//                 'total' => $totalCount,
//                 'active' => $activeCount,
//                 'inactive' => $inactiveCount,
//             ];

//             return view('dashboard.emails.templates.index', compact('templates', 'filterCounts'));
//         } catch (\Exception $e) {
//             Log::error('Error loading email templates', [
//                 'user_id' => auth()->id(),
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString()
//             ]);
            
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Unable to load email templates. Please try again.'
//                 ], 500);
//             }

//             return back()->with('error', 'Unable to load email templates. Please try again.');
//         }
//     }

//     /**
//      * API endpoint for loading templates for dropdown
//      */
//     public function getTemplatesForDropdown(Request $request)
//     {
//         try {
//             $templates = EmailTemplate::where('is_active', true)
//                 ->orderBy('name')
//                 ->get(['id', 'name', 'subject', 'body']);

//             return response()->json([
//                 'success' => true,
//                 'templates' => $templates
//             ]);
            
//         } catch (\Exception $e) {
//             Log::error('Error loading templates for dropdown', [
//                 'user_id' => auth()->id(),
//                 'error' => $e->getMessage()
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Unable to load templates'
//             ], 500);
//         }
//     }

//     /**
//      * Show the form for creating a new email template.
//      */
//     public function create()
//     {
//         return view('dashboard.emails.templates.create');
//     }

//     /**
//      * Store a newly created email template.
//      */
//     public function store(Request $request)
//     {
//         // Enhanced validation with detailed error messages
//         try {
//             $validated = $request->validate([
//                 'name' => [
//                     'required',
//                     'string',
//                     'max:255',
//                     'unique:email_templates,name,NULL,id'
//                 ],
//                 'subject' => 'required|string|max:255',
//                 'body' => 'required|string|min:10',
//                 'is_active' => 'sometimes'
//             ], [
//                 'name.required' => 'Template name is required.',
//                 'name.unique' => 'You already have a template with this name. Please choose a different name.',
//                 'name.max' => 'Template name cannot exceed 255 characters.',
//                 'subject.required' => 'Email subject is required.',
//                 'subject.max' => 'Email subject cannot exceed 255 characters.',
//                 'body.required' => 'Email content is required.',
//                 'body.min' => 'Email content must be at least 10 characters long.',
//             ]);
//         } catch (ValidationException $e) {
//             Log::info('Validation failed for email template creation', [
//                 'user_id' => auth()->id(),
//                 'errors' => $e->errors(),
//                 'input' => $request->except(['_token'])
//             ]);

//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Please fix the validation errors.',
//                     'errors' => $e->errors()
//                 ], 422);
//             }

//             throw $e;
//         }

//         // Check if user exists and is authenticated
//         if (!auth()->check()) {
//             Log::warning('Unauthenticated user trying to create email template');
            
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'You must be logged in to create templates.'
//                 ], 401);
//             }

//             return redirect()->route('login')->with('error', 'Please log in to continue.');
//         }

//         // Additional validation for HTML content
//         $cleanBody = strip_tags($validated['body']);
//         if (empty(trim($cleanBody))) {
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Email content cannot be empty or contain only HTML tags.',
//                     'errors' => ['body' => ['Email content cannot be empty or contain only HTML tags.']]
//                 ], 422);
//             }

//             return back()->withErrors(['body' => 'Email content cannot be empty or contain only HTML tags.'])->withInput();
//         }

//         DB::beginTransaction();
//         try {
//             $template = EmailTemplate::create([
//                 'name' => trim($validated['name']),
//                 'subject' => trim($validated['subject']),
//                 'body' => $validated['body'],
//                 'is_active' => $request->boolean('is_active', false)
//                 // created_by and updated_by will be automatically set by the model
//             ]);

//             DB::commit();

//             Log::info('Email template created successfully', [
//                 'template_id' => $template->id,
//                 'template_name' => $template->name
//             ]);

//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Email template "' . $template->name . '" created successfully!',
//                     'template' => $template->only(['id', 'name', 'subject', 'is_active'])
//                 ], 201);
//             }

//             return redirect()->route('dashboard.email-templates.index')
//                 ->with('success', 'Email template "' . $template->name . '" created successfully!');

//         } catch (\Illuminate\Database\QueryException $e) {
//             DB::rollback();
            
//             // Check for specific database errors
//             $errorMessage = 'Failed to save template to database.';
            
//             if (str_contains($e->getMessage(), 'Duplicate entry')) {
//                 $errorMessage = 'A template with this name already exists.';
//             } elseif (str_contains($e->getMessage(), 'Data too long')) {
//                 $errorMessage = 'Template content is too long. Please reduce the content size.';
//             } elseif (str_contains($e->getMessage(), 'foreign key constraint')) {
//                 $errorMessage = 'Invalid user reference. Please log out and log back in.';
//             }

//             Log::error('Database error creating email template', [
//                 'user_id' => auth()->id(),
//                 'error' => $e->getMessage(),
//                 'sql' => $e->getSql() ?? 'N/A',
//                 'input' => $request->except(['_token', 'body'])
//             ]);
            
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => $errorMessage
//                 ], 500);
//             }

//             return back()->with('error', $errorMessage)->withInput();

//         } catch (\Exception $e) {
//             DB::rollback();
            
//             Log::error('Unexpected error creating email template', [
//                 'user_id' => auth()->id(),
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString(),
//                 'input' => $request->except(['_token'])
//             ]);
            
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'An unexpected error occurred while creating the template. Please try again.'
//                 ], 500);
//             }

//             return back()->with('error', 'An unexpected error occurred. Please try again.')->withInput();
//         }
//     }

//     /**
//      * Display the specified email template.
//      */
//     public function show($id)
//     {
//         try {
//             $template = EmailTemplate::with(['createdBy:id,name', 'updatedBy:id,name'])
//                 ->findOrFail($id);

//             return view('dashboard.emails.templates.show', compact('template'));
//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             Log::warning('Email template not found', [
//                 'template_id' => $id
//             ]);

//             return back()->with('error', 'Email template not found or you do not have permission to view it.');
//         }
//     }

//     /**
//      * Show the form for editing the specified email template.
//      */
//     public function edit($id)
//     {
//         try {
//             $template = EmailTemplate::with(['createdBy:id,name', 'updatedBy:id,name'])
//                 ->findOrFail($id);

//             return view('dashboard.emails.templates.edit', compact('template'));
//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             Log::warning('Email template not found for editing', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $id
//             ]);

//             return redirect()->route('dashboard.email-templates.index')
//                 ->with('error', 'Email template not found or you do not have permission to edit it.');
//         }
//     }

//     /**
//      * Update the specified email template.
//      */
//     public function update(Request $request, $id)
//     {
//         try {
//             $template = EmailTemplate::findOrFail($id);
//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Email template not found or you do not have permission to edit it.'
//                 ], 404);
//             }

//             return redirect()->route('dashboard.email-templates.index')
//                 ->with('error', 'Email template not found or you do not have permission to edit it.');
//         }

//         try {
//             $validated = $request->validate([
//                 'name' => [
//                     'required',
//                     'string',
//                     'max:255',
//                     'unique:email_templates,name,' . $id . ',id'
//                 ],
//                 'subject' => 'required|string|max:255',
//                 'body' => 'required|string|min:10',
//                 'is_active' => 'sometimes'
//             ], [
//                 'name.required' => 'Template name is required.',
//                 'name.unique' => 'You already have another template with this name.',
//                 'subject.required' => 'Email subject is required.',
//                 'body.required' => 'Email content is required.',
//                 'body.min' => 'Email content must be at least 10 characters long.',
//             ]);
//         } catch (ValidationException $e) {
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Please fix the validation errors.',
//                     'errors' => $e->errors()
//                 ], 422);
//             }

//             throw $e;
//         }

//         DB::beginTransaction();
//         try {
//             $template->update([
//                 'name' => trim($validated['name']),
//                 'subject' => trim($validated['subject']),
//                 'body' => $validated['body'],
//                 'is_active' => $request->has('is_active') ? true : false
//                 // updated_by will be automatically set by the model
//             ]);

//             DB::commit();

//             Log::info('Email template updated successfully', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $template->id,
//                 'template_name' => $template->name
//             ]);

//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => true,
//                     'message' => 'Email template "' . $template->name . '" updated successfully!',
//                     'template' => $template->only(['id', 'name', 'subject', 'is_active'])
//                 ]);
//             }

//             return redirect()->route('dashboard.email-templates.index')
//                 ->with('success', 'Email template "' . $template->name . '" updated successfully!');

//         } catch (\Exception $e) {
//             DB::rollback();
            
//             Log::error('Error updating email template', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $id,
//                 'error' => $e->getMessage()
//             ]);
            
//             if ($request->wantsJson()) {
//                 return response()->json([
//                     'success' => false,
//                     'message' => 'Failed to update the email template. Please try again.'
//                 ], 500);
//             }

//             return back()->with('error', 'Failed to update the email template. Please try again.')->withInput();
//         }
//     }

//     /**
//      * Remove the specified email template.
//      */
//     public function destroy($id)
//     {
//         try {
//             $template = EmailTemplate::findOrFail($id);

//             $templateName = $template->name;
//             $template->delete();

//             Log::info('Email template deleted successfully', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $id,
//                 'template_name' => $templateName
//             ]);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Email template "' . $templateName . '" deleted successfully!'
//             ]);

//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             Log::warning('Attempt to delete non-existent email template', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $id
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Email template not found or you do not have permission to delete it.'
//             ], 404);

//         } catch (\Exception $e) {
//             Log::error('Error deleting email template', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $id,
//                 'error' => $e->getMessage()
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to delete the email template. Please try again.'
//             ], 500);
//         }
//     }

//     /**
//      * Duplicate an existing email template.
//      */
//     public function duplicate($id)
//     {
//         try {
//             $originalTemplate = EmailTemplate::findOrFail($id);

//             // Generate unique name for the copy
//             $copyName = $originalTemplate->name . ' (Copy)';
//             $counter = 1;
//             while (EmailTemplate::where('name', $copyName)->exists()) {
//                 $copyName = $originalTemplate->name . ' (Copy ' . ++$counter . ')';
//             }

//             $duplicatedTemplate = EmailTemplate::create([
//                 'user_id' => auth()->id(),
//                 'name' => $copyName,
//                 'subject' => $originalTemplate->subject,
//                 'body' => $originalTemplate->body,
//                 'is_active' => $originalTemplate->is_active
//                 // created_by and updated_by will be automatically set by the model
//             ]);

//             Log::info('Email template duplicated successfully', [
//                 'user_id' => auth()->id(),
//                 'original_template_id' => $id,
//                 'new_template_id' => $duplicatedTemplate->id,
//                 'new_template_name' => $copyName
//             ]);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Email template duplicated as "' . $copyName . '"',
//                 'template' => $duplicatedTemplate->only(['id', 'name', 'subject', 'is_active'])
//             ]);

//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Original template not found or you do not have permission to duplicate it.'
//             ], 404);

//         } catch (\Exception $e) {
//             Log::error('Error duplicating email template', [
//                 'user_id' => auth()->id(),
//                 'template_id' => $id,
//                 'error' => $e->getMessage()
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to duplicate the email template. Please try again.'
//             ], 500);
//         }
//     }

//     /**
//      * Send a test email using the template.
//      */
//     public function sendTestEmail(Request $request)
//     {
//         try {
//             $validated = $request->validate([
//                 'test_email' => 'required|email',
//                 'template_id' => 'sometimes|exists:email_templates,id',
//                 'subject' => 'sometimes|string', // إضافة هذا الحقل
//                 'body' => 'sometimes|string' // إضافة هذا الحقل
//             ], [
//                 'test_email.required' => 'Test email address is required.',
//                 'test_email.email' => 'Please enter a valid email address.',
//                 'template_id.exists' => 'Selected template does not exist.'
//             ]);
//         } catch (ValidationException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Please provide a valid email address.',
//                 'errors' => $e->errors()
//             ], 422);
//         }

//         try {
//             // استخدام المحتوى الحالي من النموذج إذا كان موجوداً (لاختبار التعديلات غير المحفوظة)
//             if ($request->has('subject') && $request->has('body')) {
//                 $subject = $request->input('subject');
//                 $body = $request->input('body');
//             }
//             // إذا لم يكن هناك محتوى من النموذج، استخدام القالب إذا كان template_id موجوداً
//             else if ($request->has('template_id')) {
//                 $template = EmailTemplate::findOrFail($request->template_id);
//                 $subject = $template->subject;
//                 $body = $template->body;
//             }
//             // إذا لم يكن أي منهما موجوداً، استخدام المحتوى الافتراضي
//             else {
//                 $subject = $request->input('subject', 'Test Email');
//                 $body = $request->input('body', '<p>This is a test email.</p>');
//             }

//             // باقي الكود كما هو...
//             $sampleData = [
//                 '[%name%]' => 'Test User',
//                 '[%email%]' => $validated['test_email'],
//                 '[%company%]' => 'Test Company',
//                 '[%phone%]' => '+1 (555) 123-4567',
//                 '[%date%]' => now()->format('Y-m-d'),
//                 '[%time%]' => now()->format('H:i:s'),
//                 '[%first_name%]' => 'Test',
//                 '[%last_name%]' => 'User'
//             ];

//             $processedSubject = str_replace(array_keys($sampleData), array_values($sampleData), $subject);
//             $processedBody = str_replace(array_keys($sampleData), array_values($sampleData), $body);

//             // Debug: سجل المحتوى قبل الإرسال
//             Log::info('Test email content', [
//                 'subject' => $subject,
//                 'processed_subject' => $processedSubject,
//                 'body_preview' => substr($body, 0, 100) . '...'
//             ]);

//             Mail::send([], [], function ($message) use ($validated, $processedSubject, $processedBody) {
//                 $message->to($validated['test_email'])
//                         ->subject('[TEST] ' . $processedSubject)
//                         ->html($processedBody);
//             });

//             Log::info('Test email sent successfully', [
//                 'user_id' => auth()->id(),
//                 'test_email' => $validated['test_email'],
//                 'template_id' => $request->template_id ?? 'form_data',
//                 'used_source' => $request->has('subject') ? 'form_data' : 'template'
//             ]);

//             return response()->json([
//                 'success' => true,
//                 'message' => 'Test email sent successfully to ' . $validated['test_email'] . '!',
//                 'used_source' => $request->has('subject') ? 'form_data' : 'template'
//             ]);

//         } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Email template not found.'
//             ], 404);

//         } catch (\Exception $e) {
//             Log::error('Error sending test email', [
//                 'user_id' => auth()->id(),
//                 'test_email' => $validated['test_email'] ?? 'N/A',
//                 'error' => $e->getMessage(),
//                 'trace' => $e->getTraceAsString()
//             ]);
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to send test email. Error: ' . $e->getMessage()
//             ], 500);
//         }
//     }
// }





namespace App\Http\Controllers\Dashboard;

use App\Models\EmailTemplate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class EmailTemplateController extends Controller
{

    public static function middleware(): array
    {
        return [
            
        ];
    }

    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

            if ($request->wantsJson()) {
                $templates = EmailTemplate::where('is_active', true)
                    ->with(['createdBy:id,name', 'updatedBy:id,name'])
                    ->orderBy('name')
                    ->get(['id', 'name', 'subject', 'body', 'created_by', 'updated_by']);

                return response()->json([
                    'success' => true,
                    'templates' => $templates
                ]);
            }

            // Build the query
            $query = EmailTemplate::query()->with(['createdBy:id,name', 'updatedBy:id,name']);

            // Apply filters
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('subject', 'LIKE', "%{$search}%")
                    ->orWhere('body', 'LIKE', "%{$search}%");
                });
            }

            if ($request->filled('status')) {
                $status = $request->get('status');
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                }
                // 'all' doesn't add any condition
            }

            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->get('date_from'));
            }

            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->get('date_to'));
            }

            // Apply sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            
            $allowedSorts = ['name', 'subject', 'created_at', 'updated_at'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
            } else {
                $query->orderBy('created_at', 'desc');
            }

            $templates = $query->paginate($perPage)->withQueryString();

            // Get filter counts for UI
            $totalCount = EmailTemplate::count();
            $activeCount = EmailTemplate::where('is_active', true)->count();
            $inactiveCount = EmailTemplate::where('is_active', false)->count();

            $filterCounts = [
                'total' => $totalCount,
                'active' => $activeCount,
                'inactive' => $inactiveCount,
            ];

            return view('dashboard.emails.templates.index', compact('templates', 'filterCounts'));
        } catch (\Exception $e) {
            Log::error('Error loading email templates', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.unable_to_load_templates')
                ], 500);
            }

            return back()->with('error', __('dashboard.emails.templates.controller.unable_to_load_templates'));
        }
    }

    public function getTemplatesForDropdown(Request $request)
    {
        try {
            $templates = EmailTemplate::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'subject', 'body']);

            return response()->json([
                'success' => true,
                'templates' => $templates
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error loading templates for dropdown', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.unable_to_load_templates_dropdown')
            ], 500);
        }
    }

    public function create()
    {
        return view('dashboard.emails.templates.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    'unique:email_templates,name,NULL,id'
                ],
                'subject' => 'required|string|max:255',
                'body' => 'required|string|min:10',
                'is_active' => 'sometimes'
            ], [
                'name.required' => __('dashboard.emails.templates.controller.template_name_required'),
                'name.unique' => __('dashboard.emails.templates.controller.template_name_unique'),
                'name.max' => __('dashboard.emails.templates.controller.template_name_max'),
                'subject.required' => __('dashboard.emails.templates.controller.email_subject_required'),
                'subject.max' => __('dashboard.emails.templates.controller.email_subject_max'),
                'body.required' => __('dashboard.emails.templates.controller.email_content_required'),
                'body.min' => __('dashboard.emails.templates.controller.email_content_min'),
            ]);
        } catch (ValidationException $e) {
            Log::info('Validation failed for email template creation', [
                'user_id' => auth()->id(),
                'errors' => $e->errors(),
                'input' => $request->except(['_token'])
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.validation_errors'),
                    'errors' => $e->errors()
                ], 422);
            }

            throw $e;
        }

        if (!auth()->check()) {
            Log::warning('Unauthenticated user trying to create email template');
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.unauthenticated_user')
                ], 401);
            }

            return redirect()->route('login')->with('error', __('dashboard.emails.templates.controller.please_login'));
        }

        $cleanBody = strip_tags($validated['body']);
        if (empty(trim($cleanBody))) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.empty_content'),
                    'errors' => ['body' => [__('dashboard.emails.templates.controller.empty_content')]]
                ], 422);
            }

            return back()->withErrors(['body' => __('dashboard.emails.templates.controller.empty_content')])->withInput();
        }

        DB::beginTransaction();
        try {
            $template = EmailTemplate::create([
                'name' => trim($validated['name']),
                'subject' => trim($validated['subject']),
                'body' => $validated['body'],
                'is_active' => $request->boolean('is_active', false)
            ]);

            DB::commit();

            Log::info('Email template created successfully', [
                'template_id' => $template->id,
                'template_name' => $template->name
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.emails.templates.controller.template_created_success', ['name' => $template->name]),
                    'template' => $template->only(['id', 'name', 'subject', 'is_active'])
                ], 201);
            }

            return redirect()->route('dashboard.email-templates.index')
                ->with('success', __('dashboard.emails.templates.controller.template_created_success', ['name' => $template->name]));

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollback();
            
            $errorMessage = __('dashboard.emails.templates.controller.database_error');
            
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                $errorMessage = __('dashboard.emails.templates.controller.duplicate_name_error');
            } elseif (str_contains($e->getMessage(), 'Data too long')) {
                $errorMessage = __('dashboard.emails.templates.controller.content_too_long');
            } elseif (str_contains($e->getMessage(), 'foreign key constraint')) {
                $errorMessage = __('dashboard.emails.templates.controller.invalid_user_reference');
            }

            Log::error('Database error creating email template', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'sql' => $e->getSql() ?? 'N/A',
                'input' => $request->except(['_token', 'body'])
            ]);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return back()->with('error', $errorMessage)->withInput();

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Unexpected error creating email template', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->except(['_token'])
            ]);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.unexpected_error_create')
                ], 500);
            }

            return back()->with('error', __('dashboard.emails.templates.controller.unexpected_error_create'))->withInput();
        }
    }

    public function show($id)
    {
        try {
            $template = EmailTemplate::with(['createdBy:id,name', 'updatedBy:id,name'])
                ->findOrFail($id);

            return view('dashboard.emails.templates.show', compact('template'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Email template not found', [
                'template_id' => $id
            ]);

            return back()->with('error', __('dashboard.emails.templates.controller.template_not_found'));
        }
    }

    public function edit($id)
    {
        try {
            $template = EmailTemplate::with(['createdBy:id,name', 'updatedBy:id,name'])
                ->findOrFail($id);

            return view('dashboard.emails.templates.edit', compact('template'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Email template not found for editing', [
                'user_id' => auth()->id(),
                'template_id' => $id
            ]);

            return redirect()->route('dashboard.email-templates.index')
                ->with('error', __('dashboard.emails.templates.controller.template_not_found_edit'));
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $template = EmailTemplate::findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.template_not_found_update')
                ], 404);
            }

            return redirect()->route('dashboard.email-templates.index')
                ->with('error', __('dashboard.emails.templates.controller.template_not_found_update'));
        }

        try {
            $validated = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    'unique:email_templates,name,' . $id . ',id'
                ],
                'subject' => 'required|string|max:255',
                'body' => 'required|string|min:10',
                'is_active' => 'sometimes'
            ], [
                'name.required' => __('dashboard.emails.templates.controller.template_name_required'),
                'name.unique' => __('dashboard.emails.templates.controller.template_name_unique'),
                'subject.required' => __('dashboard.emails.templates.controller.email_subject_required'),
                'body.required' => __('dashboard.emails.templates.controller.email_content_required'),
                'body.min' => __('dashboard.emails.templates.controller.email_content_min'),
            ]);
        } catch (ValidationException $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.validation_errors'),
                    'errors' => $e->errors()
                ], 422);
            }

            throw $e;
        }

        DB::beginTransaction();
        try {
            $template->update([
                'name' => trim($validated['name']),
                'subject' => trim($validated['subject']),
                'body' => $validated['body'],
                'is_active' => $request->has('is_active') ? true : false
            ]);

            DB::commit();

            Log::info('Email template updated successfully', [
                'user_id' => auth()->id(),
                'template_id' => $template->id,
                'template_name' => $template->name
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.emails.templates.controller.template_updated_success', ['name' => $template->name]),
                    'template' => $template->only(['id', 'name', 'subject', 'is_active'])
                ]);
            }

            return redirect()->route('dashboard.email-templates.index')
                ->with('success', __('dashboard.emails.templates.controller.template_updated_success', ['name' => $template->name]));

        } catch (\Exception $e) {
            DB::rollback();
            
            Log::error('Error updating email template', [
                'user_id' => auth()->id(),
                'template_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.emails.templates.controller.failed_to_update_template')
                ], 500);
            }

            return back()->with('error', __('dashboard.emails.templates.controller.failed_to_update_template'))->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $template = EmailTemplate::findOrFail($id);

            $templateName = $template->name;
            $template->delete();

            Log::info('Email template deleted successfully', [
                'user_id' => auth()->id(),
                'template_id' => $id,
                'template_name' => $templateName
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.emails.templates.controller.template_deleted_success', ['name' => $templateName])
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::warning('Attempt to delete non-existent email template', [
                'user_id' => auth()->id(),
                'template_id' => $id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.template_not_found_delete')
            ], 404);

        } catch (\Exception $e) {
            Log::error('Error deleting email template', [
                'user_id' => auth()->id(),
                'template_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.failed_to_delete_template')
            ], 500);
        }
    }

    public function duplicate($id)
    {
        try {
            $originalTemplate = EmailTemplate::findOrFail($id);

            $copyName = $originalTemplate->name . ' (Copy)';
            $counter = 1;
            while (EmailTemplate::where('name', $copyName)->exists()) {
                $copyName = $originalTemplate->name . ' (Copy ' . ++$counter . ')';
            }

            $duplicatedTemplate = EmailTemplate::create([
                'user_id' => auth()->id(),
                'name' => $copyName,
                'subject' => $originalTemplate->subject,
                'body' => $originalTemplate->body,
                'is_active' => $originalTemplate->is_active
            ]);

            Log::info('Email template duplicated successfully', [
                'user_id' => auth()->id(),
                'original_template_id' => $id,
                'new_template_id' => $duplicatedTemplate->id,
                'new_template_name' => $copyName
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.emails.templates.controller.template_duplicated_success', ['name' => $copyName]),
                'template' => $duplicatedTemplate->only(['id', 'name', 'subject', 'is_active'])
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.template_not_found_duplicate')
            ], 404);

        } catch (\Exception $e) {
            Log::error('Error duplicating email template', [
                'user_id' => auth()->id(),
                'template_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.failed_to_duplicate_template')
            ], 500);
        }
    }

    public function sendTestEmail(Request $request)
    {
        try {
            $validated = $request->validate([
                'test_email' => 'required|email',
                'template_id' => 'sometimes|exists:email_templates,id',
                'subject' => 'sometimes|string',
                'body' => 'sometimes|string'
            ], [
                'test_email.required' => __('dashboard.emails.templates.controller.test_email_required'),
                'test_email.email' => __('dashboard.emails.templates.controller.test_email_invalid'),
                'template_id.exists' => __('dashboard.emails.templates.controller.template_id_invalid')
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.validation_errors'),
                'errors' => $e->errors()
            ], 422);
        }

        try {
            if ($request->has('subject') && $request->has('body')) {
                $subject = $request->input('subject');
                $body = $request->input('body');
            } else if ($request->has('template_id')) {
                $template = EmailTemplate::findOrFail($request->template_id);
                $subject = $template->subject;
                $body = $template->body;
            } else {
                $subject = $request->input('subject', 'Test Email');
                $body = $request->input('body', '<p>This is a test email.</p>');
            }

            $sampleData = [
                '[%name%]' => 'Test User',
                '[%email%]' => $validated['test_email'],
                '[%company%]' => 'Test Company',
                '[%phone%]' => '+1 (555) 123-4567',
                '[%date%]' => now()->format('Y-m-d'),
                '[%time%]' => now()->format('H:i:s'),
                '[%first_name%]' => 'Test',
                '[%last_name%]' => 'User'
            ];

            $processedSubject = str_replace(array_keys($sampleData), array_values($sampleData), $subject);
            $processedBody = str_replace(array_keys($sampleData), array_values($sampleData), $body);

            Log::info('Test email content', [
                'subject' => $subject,
                'processed_subject' => $processedSubject,
                'body_preview' => substr($body, 0, 100) . '...'
            ]);

            Mail::send([], [], function ($message) use ($validated, $processedSubject, $processedBody) {
                $message->to($validated['test_email'])
                        ->subject('[TEST] ' . $processedSubject)
                        ->html($processedBody);
            });

            Log::info('Test email sent successfully', [
                'user_id' => auth()->id(),
                'test_email' => $validated['test_email'],
                'template_id' => $request->template_id ?? 'form_data',
                'used_source' => $request->has('subject') ? 'form_data' : 'template'
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.emails.templates.controller.test_email_success', ['email' => $validated['test_email']]),
                'used_source' => $request->has('subject') ? 'form_data' : 'template'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.test_email_template_not_found')
            ], 404);

        } catch (\Exception $e) {
            Log::error('Error sending test email', [
                'user_id' => auth()->id(),
                'test_email' => $validated['test_email'] ?? 'N/A',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.emails.templates.controller.test_email_failed', ['error' => $e->getMessage()])
            ], 500);
        }
    }
}