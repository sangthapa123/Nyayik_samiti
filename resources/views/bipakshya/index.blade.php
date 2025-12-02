
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card" style="width: 82%; height:fit-content; background-color:gray; text-align:center;margin-left:auto;margin-right:auto;padding:5px;">
            <b>
                <h3 style="color: white;">विपक्षवाद व्यक्तिकाे सुचि</h3>
            </b>
            <span><b>
                    <h3 style="color: white;"></h3>
                </b></span>
        </div>

        <table class="table table-bordered table-hover" style="border: 1px solid black; width:82%; text-align:center; margin-left:auto; margin-right:auto; font-size:x-small;overflow-y:scroll;">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style=" color:black;">{{__('all.type')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.pakshya')}}</th>
                    <th style=" color:black;">{{__('all.father')}}</th>
                    <th scope="col" style=" color:black;">{{__('all.citizenshipNo')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.address')}}</th>
                    <th colspan="2" style="text-align: center; color:black; ">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            <tbody>
            <?php $i = ($bekti->currentpage() - 1) * $bekti->perpage() + 1; ?>

                @forelse($bekti as $detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ $detail->bipakshya_full_name}}</td>
                    <td>{{ $detail->bipakshya_prakar}}</td>
                    <td>{{ $detail->bipakshya_father_name }}</td>
                    <td>{{ $detail->bipakshya_citizenship_no}}</td>
                    <td>{{$detail->municipalityBipakshya->name_np}}</td>
                    <td style="margin:2px;padding:1px; font-size:xx-small;">
                        <a href="{{route('addMudda.edit',$detail->id)}}" class="btn btn-sm btn-info" title="Edit">इडिट<i class="fas fa-edit"></i></a>
                    </td>
                    <td>
                        <form action="{{route('addMudda.destroy',$detail->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty
                @endforelse
            </tbody>
        </table>
        <div style="float: right; margin-right:15%;"> {{$bekti->links()}}</div>
        <div class="d-flex justify-content-center">
        </div>
    </div>
</div>
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card" style="width: 82%; height:fit-content; background-color:gray; text-align:center;margin-left:auto;margin-right:auto;padding:5px;">
            <b>
                <h3 style="color: white;">विपक्षवाद संस्थाकाे सुचि</h3>
            </b>
            <span><b>
                    <h3 style="color: white;"></h3>
                </b></span>
        </div>

        <table class="table table-bordered table-hover" style="border: 1px solid black; width:82%; text-align:center; margin-left:auto; margin-right:auto; font-size:x-small">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style=" color:black;">{{__('all.company')}}</th>
                    <th style=" color:black;">{{__('all.type')}}</th>
                    <th style=" color:black;">{{__('all.darta')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.address')}}</th>
                    <th colspan="2" style="text-align: center; color:black; ">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            <tbody>
            <?php $i = ($sastha->currentpage() - 1) * $sastha->perpage() + 1; ?>

                @forelse($sastha as $details)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ $details->bipakshya_sastha_name}}</td>
                    <td>{{ $details->bipakshya_prakar}}</td>
                    <td>{{ $details->bipakshya_sastha_darta_karyelaye }}</td>
                    <td>{{$details->municipalityBipakshyaSastha->name_np}}</td>
                    <td style="margin:2px;padding:1px; font-size:xx-small;">
                        <a href="{{route('addMudda.edit',$details->id)}}" class="btn btn-sm btn-info" title="Edit">इडिट <i class="fas fa-edit"></i></a>
                    </td>
                    <td>
                        <form action="{{route('addMudda.destroy',$details->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty
                @endforelse
            </tbody>
        </table>
        <div style="float: right; margin-right:15%;"> {{$sastha->links()}}</div>
        <div class="d-flex justify-content-center">
        </div>
    </div>
</div>
