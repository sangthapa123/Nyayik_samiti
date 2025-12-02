<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card" style="width: 82%; height:fit-content; background-color:gray; text-align:center;margin-left:auto;margin-right:auto;padding:5px;">
            <b>
                <h3 style="color: white;">मिति र फाइलहरूकाे सुचि</h3>
            </b>
            <span><b>
                    <h3 style="color: white;"></h3>
                </b></span>
        </div>

        <table class="table table-bordered table-hover" style="border: 1px solid black; width:82%; text-align:center; margin-left:auto; margin-right:auto; font-size:x-small">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style=" color:black;">{{__('all.tarekh')}}</th>
                    <th style=" color:black;">{{__('all.myad')}}</th>
                    <th style=" color:black;">{{__('all.myadBujheko')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.pesi')}}</th>
                    <th style=" color:black;">{{__('all.faisala')}}</th>
                    <th style=" color:black;">{{__('all.waris')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.citizenship')}}</th>
                    <th colspan="2" style="text-align: center; color:black; ">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            <tbody>
            <?php $i = ($dates->currentpage() - 1) * $dates->perpage() + 1; ?>

                @forelse($dates as $date)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ $date->tarekh_miti}}</td>
                    <td>{{ $date->myad_jari_miti}}</td>
                    <td>{{ $date->myad_bujheko_miti }}</td>
                    <td>{{$date->pesi_miti}}</td>
                    <td>{{$date->faisala_miti}}</td>
                    <td><img width="50px" src="{{ public_asset('')}}/{{ $date->nibedan_baris }}" alt="image"></td>
                    <td><img width="50px" src="{{ public_asset('')}}/{{ $date->nagariktako_pratilipi }}" alt="image"></td>
                    <td style="margin:2px;padding:1px; font-size:xx-small;">
                        <a href="{{url('addMudda.edit',$date->id)}}" class="btn btn-sm btn-info" title="Edit">इडिट <i class="fas fa-edit"></i></a>
                    </td>
                    <td>
                        <form action="{{url('addMudda.destroy',$date->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>

                @empty
                @endforelse
            </tbody>
        </table>
        <div style="float: right; margin-right:15%;"> {{$dates->links()}}</div>
        <div class="d-flex justify-content-center">
        </div>
    </div>
</div>