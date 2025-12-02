@extends('main')
@section('body')
<div class="container p-4">
    <div class="row justify-content-center mt-2">
        <div class="border p-3" style="border: none; background-color:white;">
            <div class=" row">
                <div class="col-md-5">
                    <table>
                        <tr>
                            <td>
                                <span>
                                    <h4><b>विषय:सरकारवादि देवानी</b></h4>
                                </span>
                            </td>
                        </tr>
                </div>
                <div class="col-md-7">
                    <tr>
                        <td> <a href="#" class="btn btn-sm btn-info" title="Edit">इडिट <i class="fas fa-edit"></i></a></span>
                            <a href='' class="btn btn-sm btn-primary " title="view">प्रिन्ट गर्नुहाेस् <i class="fa fa-print" aria-hidden="true"></i></a></span>
                            <a href='#' class="btn btn-sm btn-danger " title="setting">सेटिङ्ग <i class="fa fa-cog"></i></a></span>
                        </td>
                        <td>
                            <form action="#" method="post">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                </div>
                </table>
            </div>
        </div>
  
    </div>
    <div class="card p-3">
            <div class="row">
                <div class="col-md-6">
                    <h4><b>मुद्दाकाे विस्तृत विवरण</b></h4><br>
                    <div class="row">
                        <div class="col-md-6">
                            <span>मुद्दाकाे किसीम</span>
                        </div>
                        <div class="col-md-6">
                            <span>
                                dafa 47 upadafa 1
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection