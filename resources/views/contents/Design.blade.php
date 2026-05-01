<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', 'Cafe Demo')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LZN37fbdNl6gEk+KGBON+SxEXHdT4LkmI9eZbx7AWPdw48/s7vZBRH9p4KSkvH2m" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeo6lq6bLvj6vM1dLHZbZ5qx4Yh5uI51IJqMuw2Qp7BkFkgj" crossorigin="anonymous"></script>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #faf3e0;
            color: #333;
            overflow-x: hidden;
        }

        h2 {
            text-align: center;
            padding: 20px;
            color: #333;
            background-color: #e9d5a1;
            margin: 0;
            font-weight: 500;
            font-size: 28px;
        }

        .container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 18px;
        }

        th,
        td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e0d3b8;
        }

        th {
            background-color: #e9d5a1;
            color: #333;
            font-weight: 500;
        }

        tr:nth-child(even) {
            background-color: #f5f0e6;
        }

        tr:hover {
            background-color: #ece4d3;
        }
        .btn-custom-login {
        background-color: #a37f59; /* สีพื้นหลังที่เข้ากับธีม */
        color: #fff; /* สีตัวอักษร */
        border: none;
    }
    .btn-custom-back {
        background-color: #d8c4a3;
        color: #333;
        border: none;
    }
    .btn-custom-login:hover,
    .btn-custom-back:hover {
        background-color: #8c6b4f; /* สีเมื่อ hover */
        color: #fff;
    }
    </style>
</head>

<body>
   
    <div class="container">
        @yield('contents')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.7/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.querySelector('#tbContents').addEventListener('click', (e) => {
            if (e.target.matches('.delete-item')) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be edit status this record!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update status!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.delete($url + '/contents/' + e.target.dataset.id).then((response) => {
                            Swal.fire(
                                'Updated!',
                                'Your record has been updated.',
                                'success'
                            );

                            setTimeout(() => {
                                window.location.href = $url;
                            }, 2000);
                        });
                    }
                });
            }
        });
    </script>

    <script>
        var $url = {!! json_encode(url('/')) !!};
    </script>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const togglePasswordIcon = document.getElementById('togglePasswordIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                togglePasswordIcon.classList.remove('fa-eye');
                togglePasswordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                togglePasswordIcon.classList.remove('fa-eye-slash');
                togglePasswordIcon.classList.add('fa-eye');
            }
        });
    </script>
</body>

</html>
