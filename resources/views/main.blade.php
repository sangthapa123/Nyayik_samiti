<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>


    <link rel="stylesheet" href="{{public_asset('css/custom.css')}}" />
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css" integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="{{public_asset('css/app.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="http://143.244.128.57/plugins/nepali-date-picker/dist/nepaliDatePicker.min.css">
    <link href="http://nepalidatepicker.sajanmaharjan.com.np/nepali.datepicker/css/nepali.datepicker.v4.0.min.css" rel="stylesheet" type="text/css" />
    <link href="{{public_asset('js')}}/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="{{ public_asset( 'cus_helper/toastr/build/toastr.min.css' ) }}">

    <title>Nyayik Samiti</title>
</head>

<body>

    @include('layouts.sidebar')
    @include('layouts.header')


    @yield('body')
    @include('layouts.footer')

    @yield('script')

    <script src="{{public_asset('js/app.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="http://143.244.128.57/plugins/nepali-date-picker/dist/jquery.nepaliDatePicker.min.js"></script>
    <script src="https://unpkg.com/nepalify@0.5.0/umd/nepalify.production.min.js"></script>
    <script src="http://nepalidatepicker.sajanmaharjan.com.np/nepali.datepicker/js/nepali.datepicker.v4.0.min.js" type="text/javascript"></script>

    <!-- toastersimplify -->
    <script src="{{ public_asset( 'cus_helper/jquery-form/dist/jquery.form.min.js' ) }}"></script>
    <script src="{{ public_asset( 'cus_helper/toastr/build/toastr.min.js' ) }}"></script>
    <script src="{{ public_asset('cus_helper/simplify.js')}}"></script>
    <!--select2-->
    <script src="{{public_asset('js')}}/select2.min.js"></script>

    <script>
        function neplaiClock() {
            var d = new Date();
            var year = d.getFullYear();
            var month = 1 + d.getMonth();
            var date = d.getDate()
            var day = d.getDay();
            this.date = d;
            var nepaliCal = calendarFunctions.getBsDateByAdDate(year, month, date);
            this.nepaliDate = calendarFunctions.bsDateFormat(
                "%y %M, %d %D",
                nepaliCal.bsYear,
                nepaliCal.bsMonth,
                nepaliCal.bsDate
            )
        }

        neplaiClock.prototype.renderDate = function() {
            var $ndate = $('.n-date');
            $ndate.text(this.nepaliDate);
        }

        neplaiClock.prototype.renderClock = function() {
            var $ndate = $('.n-time');
            var d = new Date();
            var getHour = calendarFunctions.getNepaliNumber(d.getHours());
            var getMinutes = calendarFunctions.getNepaliNumber(d.getMinutes());
            var getSeconds = calendarFunctions.getNepaliNumber(d.getSeconds());
            this.nepaliclock = getHour + ':' + getMinutes + ':' + getSeconds;
            $ndate.text(this.nepaliclock);
        }
        neplaiClock.prototype.initiClock = function() {
            this.renderDate();
            this.renderClock();
        }
        var nepaliDate = new neplaiClock();
        nepaliDate.initiClock()
        setInterval(function() {
            nepaliDate.renderClock()
        }, 1000)
        setInterval(function() {
            nepaliDate.renderDate()
        }, 1000000)
    </script>

    <script>
        $('select[data-fouc]').select2();

        function getNepaliMonths() {
            return [
                'बैशाख',
                'जेठ',
                'असार',
                'श्रावण',
                'भदौ',
                'आश्विन',
                'कार्तिक',
                'मंसिर',
                'पुष',
                'माघ',
                'फाल्गुन',
                'चैत्र',
            ]
        }

        function getEnglishMonths() {
            return [
                'Baishakh',
                'Jestha',
                'Asar',
                'Shrawan',
                'Bhadau',
                'Aswin',
                'Kartik',
                'Mansir',
                'Poush',
                'Magh',
                'Falgun',
                'Chaitra',
            ];
        }

        $('#collapse-icon').addClass('fa fa-angle-double-left');
        $('[data-toggle=sidebar-colapse]').click(function() {
            SidebarCollapse();
        });

        function SidebarCollapse() {
            $('body').toggleClass('sidebar-right-visible sidebar-xs')
            $('#collapse-icon').toggleClass('fa-angle-double-left fa-angle-double-right');
        }
    </script>
    <script>
        $('body').addClass('sidebar-right-visible sidebar-xs')
    </script>
</body>

</html>