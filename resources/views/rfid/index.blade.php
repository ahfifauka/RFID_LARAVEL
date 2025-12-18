<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container text-center p-5 d-flex vh-100 flex-column justify-content-center align-items-center">
        <h1 class="display-1 mb-5">Selamat Datang, <br> Silahkan Tap Kartu Anda</h1>
        <p class="display-5" id="greeting"></p>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    {{-- <script>
        $(document).ready(function () {
    
        let lastUserId = null;
        let isShowingUser = false;
    
        function getUser() {
            $.ajax({
                type: "GET",
                url: "/api/latest-user",
                success: function (response) {
    
                    // Jika ada user dan belum sedang ditampilkan
                    if (response.user && response.user.id !== lastUserId && !isShowingUser) {
    
                        isShowingUser = true;
                        lastUserId = response.user.id;
    
                        $("#greeting").html(`Selamat datang ${response.user.name}`);
    
                        // Reset setelah 3 detik
                        setTimeout(() => {
                            $("#greeting").html('Harap Tap Kartu RFID');
                            isShowingUser = false;
                        }, 3000);
    
                    }
    
                    // Jika belum ada user sama sekali
                    if (!response.user && !isShowingUser) {
                        $("#greeting").html('Harap Tap Kartu RFID');
                    }
                }
            });
        }
    
        // Polling tiap 1 detik
        setInterval(getUser, 1000);
    });
    </script> --}}
    <script>
        $(document).ready(function () {
            let lastTag = null;
            function getUser() {
                $.ajax({
                    type: "GET",
                    url: "/api/latest-user",
                    success: function (response) {
                        console.log(response);

                        // USER TERKENALI
                        if (response.status === 'recognized' && response.tag !== lastTag) {
                            lastTag = response.tag;

                            $("#greeting").html(`Hallo, ${response.user.name}`);

                            // setTimeout(() => {
                            //     $("#greeting").html('Harap Tap Kartu RFID');
                            // }, 3000);
                        }

                        // KARTU TIDAK TERKENALI
                        else if (response.status === 'unrecognized' && response.tag !== lastTag) {
                            lastTag = response.tag;

                            $("#greeting").html('Kartu tidak dikenali');

                            // setTimeout(() => {
                            //     $("#greeting").html('Harap Tap Kartu RFID');
                            // }, 3000);
                        }

                        // IDLE (tidak ada tap aktif)
                        else if (response.status === 'idle' && !isLocked) {
                            $("#greeting").html('Harap Tap Kartu RFID');
                            lastTag = null;
                        }
                    }
                });
            }

            setInterval(getUser, 1000);
        });
    </script>
</body>

</html>