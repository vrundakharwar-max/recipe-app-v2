<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ChefController extends Controller
{
    public function index()
    {
        $chefs=User::where('role','chef')->latest()->paginate(5);

        return view('admin.chefs.index',compact('chefs'));
    }
    public function approve($id)
{
$chef = User::findOrFail($id);


$chef->chef_status = 'approved';

$chef->save();

return back()->with('success',
    'Chef Approved Successfully');

}

    public function reject($id)
    {
        $chef = User::findOrFail($id);

        $chef->chef_status = 'rejected';

        $chef->save();

        return back()->with('success',
            'Chef Rejected Successfully');
    }
}
