<?php
    session_start();
    include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Anton&family=Cookie&family=Poppins:wght@600&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400&display=swap');

        body {
            font-family:'Poppins', Arial, sans-serif;
        }

        .searchsection {
            margin: 20px 0;
            text-align: center;
        }

        .searchsection input {
            padding: 10px;
            width: 80%;
            max-width: 300px;
            font-size: 16px;
        }

        .table {
            margin-top: 20px;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table th {
            background-color: #343a40;
            color: white;
            text-align: center;
        }

        .table td {
            background-color: #f8f9fa;
            border: none;
            text-align: center;
            vertical-align: middle;
        }

        .table tbody tr {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn {
            margin: 2px;
        }

        .action {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        
    </style>
</head>
<body>
    <div class="searchsection">
        <input type="text" name="search_bar" id="search_bar" placeholder="Search by Name..." onkeyup="searchFun()">
    </div>
    <div class="container">
        <?php
            $paymanttablesql = "SELECT * FROM payment";
            $paymantresult = mysqli_query($conn, $paymanttablesql);
        ?>
        <table class="table table-bordered" id="table-data">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Room Type</th>
                    <th>Bed Type</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>No of Days</th>
                    <th>No of Rooms</th>
                    <th>Meal Type</th>
                    <th>Room Rent</th>
                    <th>Bed Rent</th>
                    <th>Meals</th>
                    <th>Total Bill</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            while ($res = mysqli_fetch_array($paymantresult)) {
            ?>
                <tr>
                    <td><?php echo $res['id'] ?></td>
                    <td><?php echo $res['Name'] ?></td>
                    <td><?php echo $res['RoomType'] ?></td>
                    <td><?php echo $res['Bed'] ?></td>
                    <td><?php echo $res['cin'] ?></td>
                    <td><?php echo $res['cout'] ?></td>
                    <td><?php echo $res['noofdays'] ?></td>
                    <td><?php echo $res['NoofRoom'] ?></td>
                    <td><?php echo $res['meal'] ?></td>
                    <td><?php echo $res['roomtotal'] ?></td>
                    <td><?php echo $res['bedtotal'] ?></td>
                    <td><?php echo $res['mealtotal'] ?></td>
                    <td><?php echo $res['finaltotal'] ?></td>
                    <td class="action">
                        <a href="invoiceprint.php?id=<?php echo $res['id'] ?>"><button class="btn "><i class="fa-solid fa-print"></i> Print</button></a>
                        <a href="paymantdelete.php?id=<?php echo $res['id'] ?>"><button class="btn ">Delete</button></a>
                    </td>
                </tr>
            <?php
            }
            ?>
            </tbody>
        </table>
    </div>

<script>
    const searchFun = () => {
        let filter = document.getElementById('search_bar').value.toUpperCase();
        let myTable = document.getElementById("table-data");
        let tr = myTable.getElementsByTagName('tr');
        for (var i = 1; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName('td')[1]; // Search by Name column
            if (td) {
                let textValue = td.textContent || td.innerText;
                if (textValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>

</body>
</html>
