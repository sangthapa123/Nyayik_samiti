<script> 
    function getDistrictByState(state,district='#district'){
        let mun = ''
        district  = $(district);
        district.empty().append("<option value=''>Loading....</option>")
        
        $.ajax({
            type :'get',
            url: '{{ url('getLocationDistrict') }}',
            data: { state: state,
                    district: district,

             },
            success: function (data){
                mun ='<option value="">Select</option>'
                $.each(data, function (k,v){
                    let select = '' 
                        mun += "<option "+select+" value='"+v.id+"'>"+v.name+"</option>"
                })
                district.empty().append(mun);
            },error:function (error){console.log(error); showErrMessage('Municipality Loading Error !')}
        });
    }
 
    function getMunicipality(state="#municipality"){
        let mun = ''
        municipality  = $(municipality);
        municipality.empty().append("<option value=''>Loading....</option>")
        $.ajax({
           type :'get',
            url: '{{ url('getLocationMunicipality') }}',
            data: { state:state },
            success: function (data){
                mun ='<option value="">Select</option>'
                $.each(data, function (k,v){
                    let select = '' 
                        mun += "<option "+select+" value='"+v.id+"'>"+v.name+"</option>"
                })
                municipality.empty().append(mun);
            },error:function (error){console.log(error); showErrMessage('Municipality Loading Error !')}
        });
    }

    function getWards(val){
        wardSelect()
    }
    wardSelect()
    function wardSelect(){
        let total = 15;
        let option = '<option value="">Select</option>';
        for(let i=1; i <= total; i++){
            option += "<option value='"+i+"'> "+i+" </option>"
        }
        $('.wardselect').empty().append(option)
    }

    function getLocationTole(dist){
        let mun = ''
        let tole  = $('#toleSelect');
        tole.empty().append("<option value=''>Loading....</option>")
        $.ajax({ type :'get', url: '{{ url('getLocationTole') }}', data: { municipality: dist },
            success: function (data){
                mun ='<option value="">Select</option>'
                $.each(data, function(k,v){
                    let select = '' 
                        mun += "<option "+select+" value='"+v.id+"'>"+v.name+"</option>"
                })
                tole.empty().append(mun).selectpicker('refresh');
            },error:function (error){console.log(error); showErrMessage('Municipality Loading Error !')}
        });
    }
</script>