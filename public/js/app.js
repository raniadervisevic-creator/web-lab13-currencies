// The page only talks to OUR backend (api/...). The backend talks to the public API.
function convert() {
  $('#result').text('Loading…');
  $.ajax({
    url: 'api/convert.php',
    data: { amount: $('#amount').val(), from: $('#from').val(), to: $('#to').val() },
    dataType: 'json'
  })
    .done(function (c) {
      $('#result').empty().append(
        $('<p class="display-6 mb-1">').text(c.result.toFixed(2) + ' ' + c.to),
        $('<p class="mb-0">').text('1 ' + c.from + ' = ' + c.rate + ' ' + c.to + ' · rate from ' + c.date)
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#converter').on('submit', function (event) {
    event.preventDefault();       // no page reload
    convert();
  });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  convert();
});
