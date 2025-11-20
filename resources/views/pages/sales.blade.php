@extends('layouts.app')

@section('content')
<div class="content">
  <section class="leaderboard">
    <h3>Top Sales</h3>
    <table>
      <thead>
        <tr>
          <th>Rank</th>
          <th>Name</th>
          <th>Target</th>
          <th>Persentase</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($karyawan as $key => $data)
        <tr>
          @if ($key == 0)
          <td class="rank">{{$key+1}} 🏆</td>
          @elseif ($key == 1)
          <td class="rank">{{$key+1}} 🥈</td>
          @elseif ($key == 2)
          <td class="rank">{{$key+1}} 🥉</td>
          @else
          <td class="rank">{{$key+1}}</td>
          @endif
          <td class="name">{{$data['nama']}}</td>
          <td class="sales">1.000.000</td>
          <td class="percentage">{{$data['persentase']}}%</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </section>

  <section class="chart-container">
    <h3>Sales Performance Chart</h3>
    <div id="chart"></div>
  </section>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-12">

        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            Send Email Notification
          </div>

          <div class="card-body">
            <form id="sendEmail" method="POST" action="{{ route('send.email') }}">
              @csrf
              @method('POST')
              <div class="mb-3">
                <label class="form-label">Recipient Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>

              <button class="btn btn-primary w-100" type="submit">Send Email</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>


</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/apexcharts/apexcharts.js') }}"></script>
<script>
  var options = {
    series: [{
      name: 'Sales',
      data: JSON.parse(@json($output)),
    }],
    chart: {
      type: 'line',
      height: 400,
      toolbar: {
        show: false
      }
    },
    stroke: {
      curve: 'smooth',
      width: 3
    },
    markers: {
      size: 5
    },
    colors: ['#D21919FF'],
    xaxis: {
      title: {
        text: 'Nama Karyawan'
      },
      categories: JSON.parse(@json($labels)),
      labels: {
        rotate: -45,
        style: {
          fontSize: '12px'
        }
      }
    },
    yaxis: {
      title: {
        text: 'Sales (Rp)'
      },
      labels: {
        formatter: function(value) {
          return 'Rp' + (value / 1000) + 'k';
        }
      }
    },
    tooltip: {
      y: {
        formatter: function(value) {
          return 'Rp' + value.toLocaleString();
        }
      }
    }
  };

  var chart = new ApexCharts(document.querySelector("#chart"), options);
  chart.render();

  $('#sendEmail').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
      type: 'POST',
      url: "{{ route('send.email') }}",
      data: $(this).serialize(),
      beforeSend: function() {
        Swal.fire({
          title: 'Loading...',
          text: 'Sending data...',
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });
      },
      success: function(response) {
        Swal.fire(
          'Success!',
          'Email has been sent.',
          'success'
        );
      },
      error: function(xhr, status, error) {
        Swal.fire(
          'Error!',
          'There was an error sending the email.',
          'error'
        );
      }
    });
  });
</script>
@endpush