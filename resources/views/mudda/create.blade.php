@extends('main')

@section('body')
<div class="container">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header"></div>
                </h3>

                <div class="card-body">
                    <form method="post" action="{{route('mudda_create.store')}}">
                        @csrf
                        <div class="border " style="border: 2px solid black;padding:10px; background: white">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">दर्ता मिति <span style="color: red;">*</span></label>
                                    </div>
                                    <input type="text" class="form-control" id="darta_miti_dekhi" value="" name="darta_miti_dekhi" style="margin-bottom: 20px;" placeholder="देखी">
                                    <input type="text" class="form-control" id="darta_miti_samma" value="" name="darta_miti_samma" style="margin-bottom: 20px;" placeholder="सम्म">
                                </div>


                                <div class="col-md-6">
                                    <label class="" for="darta_miti">आर्थिक बर्ष</label>
                                    <div class="row ">
                                        <div class="col-md-12 input-group">
                                            <select type="text" name="aarthik_barsha" id="aarthik_barsha" name="aarthik_barsha" class="form-control">
                                                <option value="Selected">2077/078</option>
                                                <option value="2078/079">2078/079</option>
                                                <option value="2079/080">2079/080</option>
                                            </select>
                                            <input type="text" class="form-control" id="darta_number" name="darta_number" value="" placeholder="Darta number">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">विषय <span style="color: red;">*</span></label>

                                        <select type="text" class="form-control" id="bisaye" value="" name="bisaye" style="margin-bottom: 20px;" placeholder="please enter Bank Name">
                                            <option value="selected">Choose</option>
                                            <option value="laingik hinsa">ghar jagga</option>
                                            <option value="ansha">ansha</option>
                                            <option value="ghar bhada">ghar bhada</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">मुद्दाकाे किसीम <span style="color: red;">*</span></label>

                                        <select type="text" class="form-control" id="muddako_kisim" value="" name="muddako_kisim" style="margin-bottom: 20px;" placeholder="please enter Bank account number">
                                            <option value="selected">choose</option>
                                            <option value="dafa 47 upadafa 1">dafa 47 upadafa 1</option>
                                            <option value="dafa 47 upadafa 2">dafa 47 upadafa 2</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">मुद्दाकाे स्तिथी <span style="color: red;">*</span></label>

                                        <select type="text" class="form-control" id="muddako_stithi" value="" name="muddako_stithi" style="margin-bottom: 20px;" placeholder="please enter Bank Name">
                                            <option value="selected">Choose</option>
                                            <option value="prakriyama">prakriyama</option>
                                            <option value="firta">firta</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">वार्ड <span style="color: red;">*</span></label>

                                        <select type="text" class="form-control  wardselect" id="ward" name="ward" value="" placeholder=" please enter your ward number">
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">पक्ष <span style="color: red;">*</span></label>

                                        <input type="text" class="form-control" id="pakshya" value="" name="pakshya" style="margin-bottom: 20px;" placeholder="please enter pakshya name">
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="fname" style="margin-bottom: 10px;">विपक्ष <span style="color: red;">*</span></label>

                                        <input type="text" class="form-control" id="bipakshya" value="" name="bipakshya" style="margin-bottom: 20px;" placeholder="please enter bipakshya name">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <button class="btn btn-success" type="submit">Submit Form</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="row justify-content-center">
    <div class="col-md-12">
        <table class="table table-bordered table-hover" style="border: 1px solid black; width:80%; text-align:center; margin-left:auto; margin-right:auto;">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style=" color:black;">{{__('all.muddaKisim')}}</th>
                    <th scope="col" style=" color:black;">{{__('all.stithi')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.pakshya')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.bipakshya')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.muddakoBisaye')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.dartaNumber')}}</th>
                    <th colspan="2" style="text-align: center; color:black; ">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            <tbody>
                <?php $i = ($mudda->currentpage() - 1) * $mudda->perpage() + 1; ?>
                @foreach($mudda as $detail)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{ $detail->muddako_kisim }}</td>
                    <td>{{ $detail->muddako_stithi }}</td>
                    <td>{{ $detail->pakshya }}</td>
                    <td>{{$detail->bipakshya}}</td>
                    <td>{{$detail->bisaye}}</td>
                    <td>{{$detail->darta_number}}</td>
                    <td style="width: 140px">
                        <a href="" class="btn btn-info btn-l" title="Edit"><i class="fas fa-edit"></i></a>
                    </td>
                    <td>
                        <form action="{{route('mudda_create.destroy',$detail->id)}}" method="post">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-xs" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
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
@endsection
@section('script')
<script src="https://unpkg.com/nepali-date-picker@2.0.1/dist/jquery.nepaliDatePicker.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://unpkg.com/nepali-date-picker@2.0.1/dist/nepaliDatePicker.min.css" crossorigin="anonymous" />

<script>
    //Nepaify the text
    nepalify.interceptElementById("pakshya");
    nepalify.interceptElementById("bipakshya");
</script>

<script>
    //Nepali date picker
    $(document).ready(function() {
        $("#darta_miti_dekhi").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });


    $(document).ready(function() {
        $("#darta_miti_samma").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });
</script>

@include('location.location_management')
@endsection