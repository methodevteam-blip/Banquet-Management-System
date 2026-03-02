<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InvoiceFooter;
use App\CPU\Helpers;
use Auth;

class InvoiceFooterController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    
        $this->middleware(function ($request, $next) {
    
            if (!Helpers::module_permission_check('banquet_setup')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'You do not have permission to perform this action. If you would like to proceed, please contact the administrator for access.');
            }
    
            return $next($request);
        });
    }
    
    /**
     * Display Invoice Footer Page
     */
    public function index()
    {
        // single record use ho raha hai
        $footer = InvoiceFooter::first();

        return view('invoice_footer.index', compact('footer'));
    }

    /**
     * Store / Update Invoice Footer
     */
   public function store(Request $request)
    {
        InvoiceFooter::updateOrCreate(
            ['id' => 1],
            [
                'header'              => $request->header,
                'body'                => $request->body,
                'footer'              => $request->footer,
                'signature_manager'   => $request->signature_manager,
                'ac_unit_note'        => $request->ac_unit_note,
                'signature_organizer' => $request->signature_organizer,
            ]
        );
    
        return response()->json([
            'message' => 'Invoice Footer Updated Successfully'
        ]);
    }
}
