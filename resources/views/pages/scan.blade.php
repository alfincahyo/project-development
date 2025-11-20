@extends('layouts.app')

@section('content')
<div id="reader"></div>

<div class="modal" tabindex="-1" id="productModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Produk Di Temukan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-hover">
          <tr>
            <td>No</td>
            <td id="productNo"></td>
          </tr>
          <tr>
            <td>Nama Produk</td>
            <td id="productName"></td>
          </tr>
          <tr>
            <td>Berat</td>
            <td id="productWeight"></td>
          </tr>
          <tr>
            <td>Status</td>
            <td id="productStatus"></td>
          </tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    function onScanSuccess(decodedText, decodedResult) {
      let code = decodedText.substring(0,5);
      if(code === "1INDO"){
        $('#productName').text('INDOMIE KARI');
        $('#productNo').text('1');
        $('#productWeight').text('100');
        $('#productStatus').text('OKE');
        $('#productModal').modal('show');
      }else if(code === "2INDO"){
        $('#productName').text('INDOMIE SOTO');
        $('#productNo').text('2');
        $('#productWeight').text('500');
        $('#productStatus').text('REJECT');
        $('#productModal').modal('show');
      }else if(code === "3INDO"){
        $('#productName').text('INDOMIE GORENG');
        $('#productNo').text('3');
        $('#productWeight').text('600');
        $('#productStatus').text('OKE');
        $('#productModal').modal('show');
      }else if(code === "4SARI"){
        $('#productName').text('SARIMI');
        $('#productNo').text('4');
        $('#productWeight').text('400');
        $('#productStatus').text('REJECT');
        $('#productModal').modal('show');
      }else if(code === "5SUPE"){
        $('#productName').text('SUPERMI');
        $('#productNo').text('5');
        $('#productWeight').text('200');
        $('#productStatus').text('OKE');
        $('#productModal').modal('show');
      }else{
        Swal.fire({
          icon: 'error',
          title: 'Produk Tidak Ditemukan',
          text: 'Silahkan Coba Lagi!',
        });
      }
    }

    function onScanError(errorMessage) {
      console.warn(`QR Code Scan Error: ${errorMessage}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
      "reader", {
        fps: 10,
        qrbox: 250
      });

    html5QrcodeScanner.render(onScanSuccess, onScanError);
  });
</script>
@endpush