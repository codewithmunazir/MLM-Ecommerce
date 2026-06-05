<?php include('uheader.php'); ?>
<style>
#progress-bar-container {
  display: none;
  width: 100%;
  max-width: 100%;
  height: 10px;
  background-color: #f3f3f3;
  margin: 10px auto;
  border-radius: 5px;
  overflow: hidden;
}

#progress-bar {
  height: 100%;
  background-color: green;
  width: 0%;
  transition: width 0.3s ease;
}
</style>

<div class="page-content">
  <div class="container-xxl">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Watch & Earn</h4>
          </div>
          <div class="card-body text-center">

<?php
$istopupyu = $userDetai->istopup;
if ($istopupyu == 1) {
          $topup_data = get_topup_date_last($userDetai->user_id); // returns object
        $last_date = isset($topup_data->topupdate) ? $topup_data->topupdate : null;

        $targetentdate = '2025-04-16 12:30:15';

        if ($last_date && strtotime($last_date) > strtotime($targetentdate)) {
            $update_topup = 0;
        

          $currentHour = date('H');
          $startHour = 8;
          $endHour = 23;
          $day_name = date('l');
        //if ($currentHour >= $startHour && $currentHour <= $endHour && $day_name != "Sunday" && $day_name != "Saturday")
          if ($currentHour >= $startHour && $currentHour <= $endHour && $day_name != "Sunday" && $day_name != "Saturday") {
            $user_iid = $userDetai->user_id;
            $isvalue = check_user_video_exists($user_iid);
            if ($isvalue) {
              echo '<h5 class="text-danger">You have already watched today\'s ad.</h5>';
            } else {
              echo '<button type="button" class="btn btn-primary" onclick="openYoutubeModal()">Watch Video</button>';
            }
          } else {
            echo '<h5 class="text-warning">Daily Ads View: Monday to Friday (8AM - 11PM)</h5>';
          }
        }else{
          echo '<h1 class="text-danger">Please, Activate your account with new plan to Continue Your earning & watch Video !</h1>';
        }
        } else {
          echo '<h5 class="text-warning">Activate your account to watch videos and earn!</h5>';
        }

?>

<!-- Progress bar -->
<!-- <div id="progress-bar-container" class="mt-3" style="display:none; width: 100%; max-width: 640px; height: 10px; background-color: #eee; margin: auto;">
  <div id="progress-bar" style="height: 100%; background-color: green; width: 0%;"></div>
</div> -->

<!-- YouTube Modal -->
<div class="modal fade" id="youtubeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Watch on YouTube</h5>
<!--         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="stopVideo()"></button> -->
      </div>
      <div class="modal-body text-center">
        <!-- <div class="g-ytsubscribe mb-3" id="ytSubBtn" data-channelid="" data-layout="default" data-count="default"></div> -->
        <div id="progress-bar-container">
          <div id="progress-bar"></div>
        </div>

        <div class="ratio ratio-16x9 mb-3">
          <iframe id="youtubeFrame" src="" allowfullscreen allow="autoplay"></iframe>
        </div>
          <button class="btn text-white" id="openFullBtn">Open in YouTube</button>
      
      </div>
    </div>
  </div>
</div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('ufooter.php'); ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://www.youtube.com/iframe_api"></script>
<script src="https://apis.google.com/js/platform.js" async defer></script>
<script type="text/javascript">
	const colors = ["red", "yellow", "orange", "cyan", "magenta"];
	let currentColorIndex = 0;

	// Get the button element
	const button = document.getElementById("openFullBtn");

	// Function to change background color
	function changeColor() {
	  // Set the button's background color to the next color in the array
	          button.style.backgroundColor = colors[currentColorIndex];
	    
	    // Update the index to point to the next color, wrapping around when necessary
	    currentColorIndex = (currentColorIndex + 1) % colors.length;
	}

	// Call the changeColor function every 1000 milliseconds (1 second)
	setInterval(changeColor, 200);
</script>

<script>
let player;
let progressBarInterval;
let isVideoPlaying = false;
let isProgressRunning = false;
let isProgressComplete = false;
let isWatchTimeSaved = false;

let videoId = '<?= $video_id; ?>';
let userId = '<?= $this->session->userdata("user_id"); ?>';
let videoUrl = `https://www.youtube.com/watch?v=${videoId}`;
let embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;

function openYoutubeModal() {
  document.getElementById("youtubeFrame").src = embedUrl;

  $('#progress-bar-container').show();
  startProgressBar();
  isProgressRunning = true;
  $(this).prop('disabled', true);

  if (window.gapi && gapi.ytsubscribe) {
    gapi.ytsubscribe.go();
  }

  document.getElementById("openFullBtn").onclick = () => {
    window.open(videoUrl, "_blank");
  };

  const youtubeModal = new bootstrap.Modal(document.getElementById('youtubeModal'), {
    backdrop: 'static',
    keyboard: false
  });
  youtubeModal.show();

  setTimeout(() => {
    document.getElementById("progress-bar-container").style.display = "block";
    startProgressBar(); // This might be redundant, but safe
  }, 500);
}

// Progress bar for 60 seconds (adjustable)
function startProgressBar() {
  let progress = 0;
  const progressBar = document.getElementById("progress-bar");
  isVideoPlaying = true;
  isProgressRunning = true;

  const progressIncrement = 100 / 60; // 60 seconds total

  progressBarInterval = setInterval(() => {
    progress += progressIncrement;
    progressBar.style.width = progress + "%";

    // Call server only once after 30 seconds
    if (progress >= 10 && !isWatchTimeSaved) { // 50% = 30 seconds if total is 60
      sendWatchTimeToServer();
    }

    if (progress >= 100) {
      clearInterval(progressBarInterval);
      isProgressComplete = true;

      const youtubeModalEl = document.getElementById('youtubeModal');
      const youtubeModal = bootstrap.Modal.getInstance(youtubeModalEl);
      if (youtubeModal) {
        youtubeModal.hide();
      }

      checkRedirect(); // Check if both conditions are met
    }
  }, 1000); // Update every second
}

function sendWatchTimeToServer() {
  if (isWatchTimeSaved) return;

  fetch('<?= base_url("User/save_watch_time"); ?>', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `video_id=${videoId}&user_id=${userId}`
  })
  .then(response => response.text())
  .then(data => {
    isWatchTimeSaved = true;
    checkRedirect();
  })
  .catch(error => {
    isWatchTimeSaved = true;
    checkRedirect(); // Still redirect even on error
    console.error('Error:', error);
  });
}

// Redirect only if both watch time is saved and progress is complete
function checkRedirect() {
  if (isProgressComplete && isWatchTimeSaved) {
    alert('Watch ads successful! Please wait while we redirect.');
    window.location.href = '<?= base_url("dashboard"); ?>';
  }
}
</script>

// <script>
// let player;
// let progressBarInterval;
// let isVideoPlaying = false;
// let isProgressRunning = false;
// let videoId = '<?= $video_id; ?>';
// let videoUrl = `https://www.youtube.com/watch?v=${videoId}`;
// let embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`;

// function openYoutubeModal() {
//   document.getElementById("youtubeFrame").src = embedUrl;

//   $('#progress-bar-container').show(); // Show the progress bar
//     startProgressBar();
//     isProgressRunning = true; // Mark progress bar as running
//     $(this).prop('disabled', true); // Disable the button after click

//   // Load YouTube subscribe button
//   if (window.gapi && gapi.ytsubscribe) {
//     gapi.ytsubscribe.go();
//   }

//   // Open in new tab button
//   document.getElementById("openFullBtn").onclick = () => {
//     window.open(videoUrl, "_blank");
//   };

//   // Show modal
//   // new bootstrap.Modal(document.getElementById('youtubeModal')).show();
//   const youtubeModal = new bootstrap.Modal(document.getElementById('youtubeModal'), {
//   backdrop: 'static',
//   keyboard: false
// });
// youtubeModal.show();

//   // Start video
//   setTimeout(() => {
//     document.getElementById("progress-bar-container").style.display = "block";
//     startProgressBar();
//   }, 500);
// }


// // Progress bar for 2 minutes (120 seconds)
// function startProgressBar() {
//   let progress = 0;
//   const progressBar = document.getElementById("progress-bar");
//   isVideoPlaying = true;
//   isProgressRunning = true;

//   // 100% / 120 seconds = ~0.833% per second
//   const progressIncrement = 100 / 60;

//   progressBarInterval = setInterval(() => {
//     progress += progressIncrement;
//     progressBar.style.width = progress + "%";

//     if (progress >= 100) {
//       clearInterval(progressBarInterval);
//       sendWatchTimeToServer();
//     }
//   }, 1000);
// }


// // Save time on server
// function sendWatchTimeToServer() {

//   fetch('<?= base_url("User/save_watch_time"); ?>', {
//     method: 'POST',
//     headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
//     body: `video_id=${videoId}&user_id=<?= $this->session->userdata("user_id"); ?>`
//   })
//   .then(response => response.text())
//   .then(data => {
//     window.location.href = '<?= base_url("dashboard"); ?>';
//   })
//   .catch(error => {
//     // alert('Task already completed or an error occurred.');
//     window.location.href = '<?= base_url("dashboard"); ?>';
//     console.error('Error:', error);
//   });

//       // Hide the modal
//   const youtubeModalEl = document.getElementById('youtubeModal');
//   const youtubeModal = bootstrap.Modal.getInstance(youtubeModalEl);
//   if (youtubeModal) {
//     youtubeModal.hide();
//   }
// }

// </script>
