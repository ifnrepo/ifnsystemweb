/* If you want to refresh the page if there is no activity then you need to figure out how to define activity. 
Let's say we refresh the page every minute unless someone presses a key or moves the mouse. 
This uses jQuery for event binding: */

// var time = new Date().getTime();
// $(document.body).bind("mousemove keypress", function (e) {
// 	time = new Date().getTime();
// });

// function refresh() {
// 	//7200000 = 2 Jam
// 	if (new Date().getTime() - time >= 3600000) keluar();
// 	else setTimeout(refresh, 10000);
// }

// setTimeout(refresh, 10000);

// function keluar() {
// 	$.ajax({
// 		// dataType: "json",
// 		type: "POST",
// 		url: base_url + "Auth/logout",
// 		data: {
// 			dta: 1,
// 		},
// 		success: function (data) {
// 			// alert(data[0]);
// 			window.location.reload(true);
// 		},
// 	});
// }

let idleTimeru;
const timedash = new Date().getTime();
// // const maxIdleTime = 3600000; // 1 Hour in milliseconds
// const maxIdleTime = 10000; // 5 Minute in milliseconds

$(document).ready(function(){
    // alert('JosJis');
    // time = new Date().getTime();
    // alert(timedash);
});

// function resetTimer() {
//     clearTimeout(idleTimer);
//     idleTimer = setTimeout(logoutUser, maxIdleTime);
// }

function refreshDash() {
    // Redirect to your CodeIgniter logout URL
    // window.location.href = base_url + "Auth/logout";
    window.location.reload();
}

function refresho() {
	//7200000 = 2 Jam
	if (new Date().getTime() - timedash >= 300000) refreshDash();
	else setTimeout(refresho, 300000);
}

setTimeout(refresho, 300000);

// // Track user interactions to reset the timer
// window.onload = resetTimer;
// // window.onmousemove = resetTimer;
// // window.onkeypress = resetTimer;
// // window.onclick = resetTimer;
// // window.onscroll = resetTimer;
