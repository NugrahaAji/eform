<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <title>E-Form Bank Lampung</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/EForm.ico') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
    body { font-family: 'Poppins', sans-serif; min-height: calc(100vh - 106px); }
    </style>
</head>
<body>

    @yield('content')


    <script async src="node_modules/@material-tailwind/html/scripts/ripple.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


<script>
function copyResi() {
  const resiInput = document.getElementById('resiNumber');
  const copyButton = document.getElementById('copyButton');
  const copyText = document.getElementById('copyText');
  const copyIcon = document.getElementById('copyIcon');

  // Copy to clipboard
  resiInput.select();
  resiInput.setSelectionRange(0, 99999); // For mobile devices

  navigator.clipboard.writeText(resiInput.value).then(function() {
    // Change button text and icon
    copyText.textContent = 'Tersalin!';
    copyIcon.innerHTML = `
      <path d="M16.6668 5L7.50016 14.1667L3.3335 10" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
    `;

    // Add success animation
    copyButton.classList.add('scale-95');

    // Reset after 2 seconds
    setTimeout(function() {
      copyText.textContent = 'Salin';
      copyIcon.innerHTML = `
        <path d="M4.16675 12.5003C3.39033 12.5003 3.00212 12.5003 2.69585 12.3732C2.28747 12.205 1.96159 11.8791 1.79341 11.4707C1.66675 11.1644 1.66675 10.7762 1.66675 10.0003V4.33366C1.66675 3.40024 1.66675 2.93353 1.84834 2.57701C2.00812 2.26304 2.26308 2.00807 2.57705 1.84829C2.93357 1.66699 3.40028 1.66699 4.33341 1.66699H10.0001C10.776 1.66699 11.1642 1.66699 11.4705 1.79366C11.8789 1.96184 12.2047 2.28772 12.3729 2.69609C12.5001 3.00236 12.5001 3.39057 12.5001 4.16699M10.1667 18.3337H15.6667C16.6002 18.3337 17.0669 18.3337 17.4234 18.1523C17.7374 17.9925 17.9924 17.7376 18.1521 17.4236C18.3334 17.0671 18.3334 16.6004 18.3334 15.667V10.167C18.3334 9.23358 18.3334 8.76687 18.1521 8.41035C17.9924 8.09638 17.7374 7.84142 17.4234 7.68164C17.0669 7.50033 16.6002 7.50033 15.6667 7.50033H10.1667C9.23333 7.50033 8.76662 7.50033 8.4101 7.68164C8.09613 7.84142 7.84117 8.09638 7.68139 8.41035C7.50008 8.76687 7.50008 9.23358 7.50008 10.167V15.667C7.50008 16.6004 7.50008 17.0671 7.68139 17.4236C7.84117 17.7376 8.09613 17.9925 8.4101 18.1523C8.76662 18.3337 9.23333 18.3337 10.1667 18.3337Z" stroke="#627084" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
      `;
      copyButton.classList.remove('scale-95');
    }, 2000);
  }).catch(function(err) {
    console.error('Failed to copy: ', err);
    alert('Gagal menyalin nomor resi');
  });
}
</script>
</body>
</html>
