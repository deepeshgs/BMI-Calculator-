let currentUnit = "metric";

function login(){
    let username = $("#username").val();
    let password = $("#password").val();

    if(username !== "" && password !== ""){
        $.post('BMI calculator.php?action=login', function(response){
            if(response === 'ok'){
                $("#loginPage").hide();
                $("#bmiPage").show();
            }
        });
    }
    else{
        alert("Please enter username and password");
    }
}

function setUnit(unit){
    currentUnit = unit;
    $("#unit").val(unit);

    if(unit === "metric"){
        $("#metricBtn").addClass("active");
        $("#imperialBtn").removeClass("active");
    } else {
        $("#imperialBtn").addClass("active");
        $("#metricBtn").removeClass("active");
    }
}

function showSavedList(){
    $("#bmiPage").addClass("hidden");
    $("#savedPage").removeClass("hidden");
}

function backToBMI(){
    $("#savedPage").addClass("hidden");
    $("#bmiPage").removeClass("hidden");
}

function showNotification(title, body) {
    if ('Notification' in window) {
        if (Notification.permission === 'granted') {
            new Notification(title, { body: body, icon: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJDMTMuMSAyIDE0IDIuOSAxNCA0VjE2QzE0IDE3LjEgMTMuMSAxOCAxMiAxOEMxMC45IDE4IDEwIDE3LjEgMTAgMTZWNFMxMC45IDIgMTIgMlpNMTIgMjJDMTMuNjYgMjIgMTMgMjAuNjYgMTMgMjBIMTFDMTEgMjAuNjYgMTEuNjYgMjIgMTIgMjJaIiBmaWxsPSIjMDBlNWZmIi8+Cjwvc3ZnPgo=' });
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    new Notification(title, { body: body, icon: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJDMTMuMSAyIDE0IDIuOSAxNCA0VjE2QzE0IDE3LjEgMTMuMSAxOCAxMiAxOEMxMC45IDE4IDEwIDE3LjEgMTAgMTZWNFMxMC45IDIgMTIgMlpNMTIgMjJDMTMuNjYgMjIgMTMgMjAuNjYgMTMgMjBIMTFDMTEgMjAuNjYgMTEuNjYgMjIgMTIgMjJaIiBmaWxsPSIjMDBlNWZmIi8+Cjwvc3ZnPgo=' });
                }
            });
        }
    }
}

$(document).ready(function(){
    if (window.BMI_CALC_DATA && window.BMI_CALC_DATA.showNotification) {
        showNotification('BMI Calculated', `Your BMI is ${window.BMI_CALC_DATA.bmi} - ${window.BMI_CALC_DATA.category}`);
    }
});
