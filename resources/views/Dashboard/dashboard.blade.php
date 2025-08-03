@extends('layouts.app')

@section('title','Dashboard Admin')

@section('contents');

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
    <div class="container-fluid">

      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Reports <span>/Today</span></h5>
            <div id="reportsChart"></div>
          </div>
        </div>
      </div><!-- End Reports -->
      
    </div>
    </div>
  </section>

</main><!-- End #main -->

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const data = @json($data);

    new ApexCharts(document.querySelector("#reportsChart"), {
      series: [{
        name: 'quantity',
        data: data.map(item => item.quantity),
      }],
      chart: {
        height: 350,
        type: 'bar',
        toolbar: {
          show: false
        },
      },
      plotOptions: {
        bar: {
          horizontal: false,
          endingShape: 'rounded',
          distributed: true,
          borderRadius: 0, // Set borderRadius
          borderWidth: 0,  // Set borderWidth
          borderSkipped: 'start' // Set borderSkipped
        },
      },
      dataLabels: {
        enabled: false
      },
      stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
      },
      colors: [
        'rgba(255, 99, 132, 0.2)',
        'rgba(255, 159, 64, 0.2)',
        'rgba(255, 205, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(201, 203, 207, 0.2)'
      ],
      xaxis: {
        categories: data.map(item => item.nama_produk),
      },
      yaxis: {
        title: {
          text: 'Quantity'
        }
      },
      fill: {
        opacity: 1,
        colors: [
          'rgba(255, 99, 132, 0.2)',
          'rgba(255, 159, 64, 0.2)',
          'rgba(255, 205, 86, 0.2)',
          'rgba(75, 192, 192, 0.2)',
          'rgba(54, 162, 235, 0.2)',
          'rgba(153, 102, 255, 0.2)',
          'rgba(201, 203, 207, 0.2)'
        ]
      },
      tooltip: {
        y: {
          formatter: function (val) {
            return val
          }
        }
      }
    }).render();
  });
</script>


@endsection