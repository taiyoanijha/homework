<?php
$date = date("l");

switch ($date) {
    case "Monday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃច័ន្ទ";
        break;
    case "Tuesday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃអង្គារ";
        break;
    case "Wednesday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃពុធ";
        break;
    case "Thursday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃព្រហស្បតិ៍";
        break;
    case "Friday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃសុក្រ";
        break;
    case "Saturday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃសៅរ៍";
        break;
    case "Sunday":
        $day = "ថ្ងៃនេះគឺ ថ្ងៃអាទិត្យ";
        break;
    default:
        $day = "មិនស្គាល់ថ្ងៃ";
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
<meta charset="UTF-8">
<title>web development</title>
<style>
    .slide-box {
        border: 4px solid #74ba24ff;  
        width: 450px;
        margin: 50px auto;
        padding: 20px;
        text-align: center;
        font-size: 26px;
        font-family: "Khmer OS", sans-serif;
        background: #130b03ff;         
        overflow: hidden;
        position: relative;
        border-radius: 12px;      
        box-shadow: 0 0 15px rgba(203, 150, 150, 0.83); /* Soft shadow */
    }

    .slide-text {
        position: relative;
        animation: slideIn 2s ease-in-out forwards;
        color: #62267eff;              
        font-weight: bold;
    }

    @keyframes slideIn {
        from { left: -100%; opacity: 0; }
        to { left: 0; opacity: 1; }
    }

    .clock {
        margin-top: 12px;
        font-size: 22px;
        color: #0066cc;           
        font-weight: bold;
    }
</style>
</head>
<body>
    <div class="slide-box">
        <div class="slide-text"><?php echo $day; ?></div>
        <div class="clock" id="clock"></div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            let h = String(now.getHours()).padStart(2, '0');
            let m = String(now.getMinutes()).padStart(2, '0');
            let s = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = h + ":" + m + ":" + s;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>
