@section('script')
<script src="https://unpkg.com/nepali-date-picker@2.0.1/dist/jquery.nepaliDatePicker.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="{{public_asset('css/nepaliDatePicker.min.css')}}" crossorigin="anonymous" />
<script>
    //nepali date picker script
    $(document).ready(function() {
        $("#myad_jari_miti").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });
    $(document).ready(function() {
        $("#tarekh_miti").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });
    $(document).ready(function() {
        $("#myad_bujheko_miti").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });
    $(document).ready(function() {
        $("#pesi_miti").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });
    $(document).ready(function() {
        $("#faisala_miti").nepaliDatePicker({
            dateFormat: "%y-%m-%d",
            closeOnDateSelect: true,
        });
    });
</script>
<script>
    //append date form (Tarekhdate)
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendTarekh tr").length + 1


        let row = `<div class="form-group row" id="appendTarekh">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendTarekh').remove();
    }

    // append date for myad jari
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendMyadJari tr").length + 1


        let row = `<div class="form-group row" id="appendMyadJari">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendMyadJari').remove();
    }
    // append date for myad jari
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendMyadBujheko tr").length + 1


        let row = `<div class="form-group row" id="appendMyadBujheko">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendMyadBujheko').remove();
    }
    // append date for myad bujheko
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendPesiMiti tr").length + 1


        let row = `<div class="form-group row" id="appendPesiMiti">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendPesiMiti').remove();
    }
    // append date for faisala miti
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendFaisalaMiti tr").length + 1


        let row = `<div class="form-group row" id="appendFaisalaMiti">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendFaisalaMiti').remove();
    }
    // append date for nibedan baris
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendNibedanWaris tr").length + 1


        let row = `<div class="form-group row" id="appendNibedanWaris">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendNibedanWaris').remove();
    }
    // append date for nagariktako pratilipi
    function create_row(table_id) {
        let table_body = $("#" + table_id);
        let length = $(".appendNagariktaPratilipi tr").length + 1


        let row = `<div class="form-group row" id="appendNagariktaPratilipi">
                                <span>
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_row(this)" id="delete">Delete</button>
                                </span>
                                     <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                <div class="">
                                    <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                </div>
                    </div>`
        table_body.append(row);
    }
    function remove_row(This) {
    This.closest('#appendNagariktaPratilipi').remove();
    }
</script>
@endsection