@extends('backend.layout.layout')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="row align-items-center my-4">
                    <div class="col"></div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addPaymentModal">
                            إضافة دفعة
                        </button>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="card shadow allData">
                    <div class="card-body">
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
                                            <th>المبلغ</th>
                                            <th>طريقة الدفع</th>
                                            <th>تاريخ الدفع</th>
                                            <th>إجراء</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $item)
                                            <tr>
                                                <td>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" name="checked" class="custom-control-input checkbox" id="i_{{$item->id}}">
                                                        <label class="custom-control-label" for="i_{{$item->id}}"></label>
                                                    </div>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->payment_method }}</td>
                                                <td>{{ $item->date }}</td>
                                                <td>
                                                    <div class="actions">
                                                        <a href="#" data-toggle="modal" data-target="#editPaymentModal{{ $item->id }}">تعديل</a>
                                                        <br>
                                                        <a href="#" data-toggle="modal" data-target="#deleteModal{{ $item->id }}">حذف</a>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Edit Payment Modal -->
 <div class="modal fade" id="editPaymentModal{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تعديل الدفعة</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('payments.update', $item->id) }}" onsubmit="return validatePayment({{ $item->id }})">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="amount">المبلغ</label>
                            <input type="number" id="amount_{{ $item->id }}" name="amount" class="form-control"
                                   min="1" max="{{ $payment->amount_remaining }}" value="{{ $item->amount }}" required>
                            <small id="amount_error_{{ $item->id }}" class="text-danger"></small>
                        </div>

                        <div class="form-group">
                            <label for="payment_date">تاريخ الدفع</label>
                            <input type="date" name="payment_date" class="form-control" value="{{ $item->date }}" required>
                        </div>

                        <div class="form-group">
                            <label for="payment_method">طريقة الدفع</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="cash" {{ $item->payment_method == 'cash' ? 'selected' : '' }}>نقدي</option>
                                <option value="bank_transfer" {{ $item->payment_method == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                                <option value="credit_card" {{ $item->payment_method == 'credit_card' ? 'selected' : '' }}>بطاقة ائتمان</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="note">ملاحظات</label>
                            <textarea name="note" class="form-control">{{ $item->note }}</textarea>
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

                                         <!-- Modal for Deleting package -->
                                            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">Are you sure?</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            هل انت متأكد من الحذف؟
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                                                            <form method="POST" action="{{ route('payments.destroy', $item->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">حذف</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة دفعة</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('payments.store') }}" onsubmit="return validatePayment('add')">
                    @csrf
                    <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                    
                    <div class="form-group">
                        <label for="amount">المبلغ</label>
                        <input type="number" id="amount_add" name="amount" class="form-control" 
                               min="1" max="{{ $payment->amount_remaining }}" required>
                        <small id="amount_error_add" class="text-danger"></small>
                    </div>

                    <div class="form-group">
                        <label for="date">تاريخ الدفع</label>
                        <input type="date" name="payment_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="payment_method">طريقة الدفع</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="cash">نقدي</option>
                            <option value="bank_transfer">تحويل بنكي</option>
                            <option value="credit_card">بطاقة ائتمان</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="note">ملاحظات</label>
                        <textarea name="note" class="form-control"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')

<script>
    function validatePayment(id) {
        let amountPaidInput = document.getElementById('amount_' + id);
        let maxAmount = parseFloat(amountPaidInput.max);
        let errorElement = document.getElementById('amount_error_' + id);
        let amountPaid = parseFloat(amountPaidInput.value);

        if (isNaN(amountPaid) || amountPaid < 1) {
            errorElement.innerText = 'يجب إدخال قيمة صالحة أكبر من 0.';
            return false;
        }

        if (amountPaid > maxAmount) {
            errorElement.innerText = 'المبلغ المدفوع لا يمكن أن يتجاوز المبلغ المتبقي (' + maxAmount + ').';
            return false;
        }

        errorElement.innerText = '';
        return true;
    }

    document.querySelectorAll('[id^="amount_"]').forEach(input => {
        input.addEventListener('input', function() {
            let max = parseFloat(this.max);
            let errorElement = document.getElementById('amount_error_' + this.id.split('_')[1]);

            if (parseFloat(this.value) > max) {
                errorElement.innerText = 'المبلغ المدفوع لا يمكن أن يتجاوز المبلغ المتبقي (' + max + ').';
            } else {
                errorElement.innerText = '';
            }
        });
    });
</script>
@endsection
