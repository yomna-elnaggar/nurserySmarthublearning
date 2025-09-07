@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col"></div>
                </div>

                <!-- Payments Table -->
                <div class="card shadow allData">
                    <div class="card-bodyy">
                        <div class="tab-content mb-1">
                            <div class="tab-pane fade show active">
                                <table class="table table-borderless table-hover">
                                    <thead style="background: #00b4d31a;">
                                        <tr>
                                            <th>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="selectAll">
                                                    <label class="custom-control-label" for="selectAll"></label>
                                                </div>
                                            </th>
                                            <th>الحضانة</th>
                                            <th>المبلغ الكلي</th>
                                            <th>المبلغ المدفوع</th>
                                            <th>المبلغ المتبقي</th>
                                            <th>تاريخ آخر دفعة</th>
                                          	<th>المدفوعات</th>
                                            <th>اجراء</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($payments as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                                        <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                                    </div>
                                                </td>
                                                <td><strong>{{ $item->nursery->name }}</strong></td>
                                                <td>{{ $item->total_amount }}</td>
                                                <td>{{ $item->amount_paid }}</td>
                                                <td>{{ $item->amount_remaining }}</td>
                                                <td>{{ $item->last_payment_date }}</td>
                                                <td>
                                                    <div class="actions">
                                                        <a href="{{route('payments.show',$item->id)}}">الدفعات</a>
                                                    </div>
                                                </td>
                                               <td>
                                                   <a href="#" data-toggle="modal" data-target="#editPaymentModal{{ $item->id }}">
                                                      <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                                                  </a>
                                              </td>
                                              <!-- Edit Payment Modal -->
                                              <div class="modal fade" id="editPaymentModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editPaymentModalLabel{{ $item->id }}" aria-hidden="true">
                                                  <div class="modal-dialog" role="document">
                                                      <div class="modal-content">
                                                          <div class="modal-header">
                                                              <h5 class="modal-title">تعديل الدفعة</h5>
                                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                  <span aria-hidden="true">&times;</span>
                                                              </button>
                                                          </div>
                                                          <div class="modal-body">
                                                              <form method="POST" action="{{ route('nursery-payments.update', $item->id) }}" onsubmit="return validatePayment({{ $item->id }})">
                                                                  @csrf


                                                                  <div class="form-group">
                                                                      <label for="amount_paid">المبلغ المدفوع</label>
                                                                      <input type="number" id="amount_paid_{{ $item->id }}" name="amount_paid"
                                                                             class="form-control" value="{{ $item->amount_paid }}"
                                                                             min="1" max="{{ $item->total_amount }}" required>
                                                                      <small class="text-danger" id="amount_error_{{ $item->id }}"></small>
                                                                  </div>

                                                                  <div class="form-group">
                                                                      <label for="payment_date">تاريخ الدفع</label>
                                                                      <input type="date" name="last_payment_date" class="form-control" value="{{ $item->last_payment_date }}" required>
                                                                  </div>

                                                                  <div class="form-group">
                                                                      <label for="notes">ملاحظات</label>
                                                                      <textarea name="notes" class="form-control">{{ $item->notes }}</textarea>
                                                                  </div>

                                                                  <div class="modal-footer">
                                                                      <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                                                                      <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                                                                  </div>
                                                              </form>
                                                          </div>
                                                      </div>
                                                  </div>
                                              </div>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                {{ $payments->links('backend.center-management.pagination') }}
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    function validatePayment(id) {
        let amountPaidInput = document.getElementById('amount_paid_' + id);
        let maxAmount = parseFloat(amountPaidInput.max);
        let errorElement = document.getElementById('amount_error_' + id);

        let amountPaid = parseFloat(amountPaidInput.value);

        if (isNaN(amountPaid) || amountPaid <= 0) {
            errorElement.innerText = 'يجب إدخال قيمة صالحة أكبر من 0.';
            return false;
        }

        if (amountPaid > maxAmount) {
            errorElement.innerText = 'المبلغ المدفوع لا يمكن أن يتجاوز المبلغ الكلي (' + maxAmount + ').';
            return false;
        }

        errorElement.innerText = '';
        return true;
    }

    document.querySelectorAll('[id^="amount_paid_"]').forEach(input => {
        input.addEventListener('input', function() {
            let max = parseFloat(this.max);
            let errorElement = document.getElementById('amount_error_' + this.id.split('_')[2]);

            if (parseFloat(this.value) > max) {
                errorElement.innerText = 'المبلغ المدفوع لا يمكن أن يتجاوز المبلغ الكلي (' + max + ').';
            } else {
                errorElement.innerText = '';
            }
        });
    });
</script>
@endsection
