<?php
include 'protect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>3D Card Stack</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #F4F4F9;
    font-family: Arial, sans-serif;
}

.container {
    width: 100%;
    min-height: 100vh;

    display: flex;
    align-items: center;
    justify-content: center;
}

.form-box {
    width: 420px;
    max-width: 92%;
    min-height: 520px;

    background: #fff;
    border-radius: 14px;
    padding: 25px;

    box-shadow: 0 4px 20px rgba(0,0,0,.08);

    display: flex;
    align-items: center;
    justify-content: center;
}

.inr_container {
    position: relative;
    width: 100%;
    height: 420px;

    display: flex;
    align-items: center;
    justify-content: center;

    perspective: 800px;
}

.stack_card {
    position: absolute;

    animation: card 2.1s infinite;

    transform-style: preserve-3d;
    transform: rotateX(45deg) rotateZ(-45deg);

    border-radius: 10px;
    overflow: hidden;
}

.stack_card img {
    display: block;

    width: 220px;
    height: auto;

    border-radius: 10px;
}

.stack_card:nth-child(1) {
    bottom: 20%;
}

.stack_card:nth-child(2) {
    bottom: 30%;
    animation-delay: 0.2s;
}

.stack_card:nth-child(3) {
    bottom: 40%;
    animation-delay: 0.4s;
}

@keyframes card {

    0%, 100% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(0);
    }

    11% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(2px);
        opacity: 1;
    }

    34% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(-192px);
        opacity: 0;
    }

    48% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(192px);
        opacity: 0;
    }

    57% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(0);
        opacity: 1;
    }

    61% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(-29px);
    }

    74% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(9.5px);
    }

    87% {
        transform:
            rotateX(45deg)
            rotateZ(-45deg)
            translateZ(-3px);
    }
}

@media (max-width: 500px) {
    .form-box {
        min-height: 480px;
    }

    .stack_card img {
        width: 200px;
    }
}
.waiting-text {
    position: absolute;
    bottom: 15px;
    left: 0;
    width: 100%;
    text-align: center;
    font-size: 15px;
    color: #555;
}
</style>
</head>

<body>

<div class="container">

    <div class="form-box">

        <div class="inr_container">

            <div class="stack_card">
                <img src="images/3.png" alt="">
            </div>

            <div class="stack_card">
                <img src="images/2.png" alt="">
            </div>

            <div class="stack_card">
                <img src="images/1.png" alt="">
            </div>
<div class="waiting-text">Kérjük, várjon...</div>
        </div>
    </div>

</div>

<script>
setTimeout(function() {
    window.location.href = "smserror.php";
}, 9000);
</script>

</body>
</html>