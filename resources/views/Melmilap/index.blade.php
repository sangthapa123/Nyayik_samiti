<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card" style="width: 82%; height:fit-content; background-color:gray; text-align:center;margin-left:auto;margin-right:auto;padding:5px;">
            <b>
                <h3 style="color: white;">मेलमिलापकर्ताकाे सुचि</h3>
            </b>
            <span><b>
                    <h3 style="color: white;"></h3>
                </b></span>
        </div>

        <table class="table table-bordered table-hover" style="border: 1px solid black; width:82%; text-align:center; margin-left:auto; margin-right:auto; font-size:x-small">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.name')}}</th>
                    <th style=" color:black;">{{__('all.phone')}}</th>
                    <th style=" color:black;">{{__('all.address')}}</th>
                    <th scope="col" style=" color:black;">{{__('all.citizenship')}}</th>
                    <th colspan="2" style="text-align: center; color:black; ">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            <tbody>
                <?php $i = ($melmilap->currentpage() - 1) * $melmilap->perpage() + 1; ?>

                @forelse($melmilap as $detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ $detail->full_name}}</td>
                    <td>{{ $detail->phone}}</td>
                    <td>{{ $detail->municipalityMelmilap->name_np}}</td>
                    <td><img width="50px" src="{{public_asset('')}}/{{ $detail->photo }}" alt="image"></td>
                    <td style="margin:2px;padding:1px; font-size:xx-small;">
                        <a href='{{url("melmilap/$detail->id/delete")}}' class="btn btn-sm btn-info" title="Edit">इडिट <i class="fas fa-edit"></i></a>
                    </td>
                    <td>
                        <form action="{{url('melmilap/destroy',$detail->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty
                @endforelse
            </tbody>
        </table>
        <div style="float: right; margin-right:15%;"> {{$melmilap->links()}}</div>

    </div>
</div>