<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\PartnerListing;
use App\Http\Controllers\Controller;
use App\Models\PartnerListingPaymnet;
use Yajra\DataTables\Facades\DataTables;

class PartnerListingController extends Controller
{
    public function managePayment(Request $request)
    {
        if($request->ajax()):
            $partnerListingPayment = PartnerListingPaymnet::where(['payment_status' => 'success'])->orderBy('id','desc');
            return DataTables::of($partnerListingPayment)
                ->addIndexColumn()
                ->editColumn('created_at', function($row){
                    return date('M dS Y', strtotime($row->created_at));
                })
                ->addColumn('expired_date', function($row){
                    return date('M dS Y', strtotime("+12 months", strtotime($row->created_at)));
                })
                ->rawColumns(['created_at', 'status', 'expired_date'])
                ->make(true);
        endif;
        return view('admin.partner-listing.manage-payments');
    }

    public function manageListing(Request $request)
    {
        if($request->ajax()):
            $partnerListings = PartnerListing::orderBy('id', 'DESC')->with('user');
            return DataTables::of($partnerListings)
                ->addIndexColumn()
                ->addColumn('action', function($row) {
                    $editUrl = route('partner.edit.partner.listing', $row->id);
                    $editBtn = '<a href="' . $editUrl . '" class="btn btn-primary btn-sm">Edit</a>';
                    $deleteBtn = '<button data-id="' . $row->id . '" class="btn btn-danger btn-sm deleteListing">Delete</button>';
                    return $editBtn . ' ' . $deleteBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        endif;

        return view('admin.partner-listing.manage-listing');
    }

    public function partnerListingEdit($id)
    {
        $partnerListing = PartnerListing::findOrFail($id);
        return view('admin.partner-listing.edit', compact('partnerListing'));
    }

    public function updatePartnerListing(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:partner_listings,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $partnerListing = PartnerListing::findOrFail($request->id);
        $partnerListing->title = $request->title;
        $partnerListing->description = $request->description;
        $partnerListing->address = $request->address;
        $partnerListing->email = $request->email;
        $partnerListing->phone = $request->phone;
        $partnerListing->save();

        return redirect()->route('partner.manage.partner.listing')->with('success', 'Partner listing updated successfully.');
    }

    public function partnerListingDelete(Request $request)
    {
        $id = $request->input('id');
        $partnerListing = PartnerListing::find($id);
        if ($partnerListing) {
            $partnerListing->delete();
            return response()->json(['status' => 'success', 'message' => 'Listing deleted successfully.']);
        }
        return response()->json(['status' => 'error', 'message' => 'Listing not found.']);
    }

    public function searchListings(Request $request)
    {
        $query = PartnerListing::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%$search%")
                  ->orWhere('description', 'LIKE', "%$search%");
            });
        }

        if ($request->filled('state')) {
            $query->where('state_id', $request->state);
        }

        if ($request->filled('region')) {
            $query->where('region_id', $request->region);
        }

        if ($request->filled('city')) {
            $query->where('city_id', $request->city);
        }

        if ($request->filled('bussiness_category')) {
            $query->where('business_category_id', $request->bussiness_category);
        }

        $partnerListings = $query->orderBy('id', 'DESC')->paginate(10);

        return view('frontend.partners.index', compact('partnerListings'));
    }
}
