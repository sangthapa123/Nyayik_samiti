@section('style')
<style>
    .btn{
        size: 5% !important;
    }
</style>
@endsection
<div class="row justify-content-center">
    <div class="col-md-12">
        <table class="table table-bordered table-hover" style="border: 1px solid black; width:85%; text-align:center; margin-left:auto; margin-right:auto; font-size:x-small">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style=" color:black;">{{__('all.aarthikbarsha')}}</th>
                    <th scope="col" style=" color:black;">{{__('all.dartamiti')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.dartaNumber')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.muddaKisim')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.muddakoBisaye')}}</th>
                    <th colspan="3" style="text-align: center; color:black; ">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            <tbody>
                <?php $i = ($addmudda->currentpage() - 1) * $addmudda->perpage() + 1; ?>
                @foreach($addmudda as $detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ $detail->aarthik_barsha }}</td>
                    <td>{{ $detail->darta_miti}}</td>
                    <td>{{ $detail->darta_number }}</td>
                    <td>{{$detail->Muddako_kisim->value_nep}}</td>
                    <td>{{$detail->Bisaye->value_nep}}</td>
                    <td style="margin:2px;padding:1px; font-size:xx-small;">
                        <a href="{{route('addMudda.edit',$detail->id)}}" class="btn btn-sm btn-info" title="Edit"  >इडिट <i class="fas fa-edit"></i></a>
                        <a href='{{url("addmudda/$detail->id/pakshya/create")}}' class="btn btn-sm btn-primary " title="Add_Pakshya" >पक्ष भर्नुहास् <i class="fa fa-plus"></i></a>
                        <a href='{{url("addmudda/$detail->id/bipakshya/create")}}' class="btn btn-sm btn-danger " title="Add_Bipakshya" >विपक्ष भर्नुहास् <i class="fa fa-plus"></i></a>
                        <a href='{{url("sambandhit/$detail->id/sambandhit/create")}}' class="btn btn-sm btn-warning " title="Add_Sambandhit"  >सम्बन्धित <i class="fa fa-plus"></i></a>
                        <a href='{{url("melmilap/$detail->id/create")}}' class="btn btn-sm btn-danger " title="Add_Melmilapkarta"  >मेलमिलापकर्ता <i class="fa fa-plus"></i></a>
                        <a href='{{url("dates/$detail->id/files/create")}}' class="btn btn-sm btn-success" title="Date&Files" >मिति र फाइल <i class="fa fa-plus"></i></a>
                    </td>
                    <td>
                        <form action="{{route('addMudda.destroy',$detail->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
        </div>
    </div>

</div>