@extends('backend.layout.layout')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-0">
                <div class="row align-items-center my-4 info-student">
                    <a href="{{ url()->previous() }}" class="text-decoration-none">
                        <span>
                            <img src="http://127.0.0.1:8000/asset/assets/images/arrow-left.png" alt="">
                            Back |
                        </span>
                    </a>
                    <span class="nameStd">{{ $classroom->name }}</span>
                </div>
                <div class="row align-items-center my-4 d-flex justify-content-between">
                    <div class="col-auto">
                        <form method="GET" class="form">
                            <div class="form-row row">
                                <!-- Month Filter -->
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1" style="font-weight: 600; color: #7A7A7A;" name="month" id="month">
                                        <option value="">Select Month</option>
                                        @foreach(range(1, 12) as $month)
                                            <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Year Filter -->
                                <div class="form-group col-auto my-0">
                                    <select class="form-control mx-1" style="font-weight: 600; color: #7A7A7A;" name="year" id="year">
                                        <option value="">Select Year</option>
                                        @foreach(range(date('Y') - 5, date('Y')) as $year)
                                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Submit Button -->
                                <div class="form-group col-auto my-0">
                                    <button type="submit" class="btn btn-primary" style="padding: 5px;
    width: 100px;
    border-radius: 17px;">Filter</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('assessments.export', ['classroom' => $classroom->id, 'month' => request('month'), 'year' => request('year')]) }}"
                            class="btn"
                            style="border-color:#DCDCDC;font-weight: 500;border-radius:12px;padding:10px 28px 10px 20px;background-color:#FFF; margin-right: 8px;">
                            <span class="fe fe-file-plus fe-16 mr-2"></span>{{ trans('dashboard.Export') }}
                        </a>

                    </div>
                </div>

                <!-- Table -->
                <div class="card shadow allData">
                    <div class="card-bodyy">
                        <div class="col-auto">
                            <a href="#" class="btn removeSelected my-2"
                                style="display: none; width: fit-content; align-items: center; float: inline-end;">
                                <span class="fe fe-trash-2 fe-16"
                                    style="border: 1px solid #DA1414; color: #DA1414; padding: 7px; border-radius: 20px;"></span>
                            </a>
                            <a href="#" class="btn btn-warning canceldSelected my-2"
                                style="display: none; width: fit-content; align-items: center; float: inline-end; color: #FFF; font-weight: 800;">Cancel Sharing
                          </a>
                          <a href="#" class="btn sendToParent my-2 mx-2"
                             style="display: none; width: fit-content; align-items: center; float: inline-end; background-color: #4CAF50; color: #FFF; font-weight: 800;">
                             Send to Parent
                          </a>
                        </div>
                        <table class="table table-borderless table-hover">
                            <thead style="background: #00b4d31a;">
                                <tr>
                                    <th style="width:5px;">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAll">
                                            <label class="custom-control-label" for="selectAll"></label>
                                        </div>
                                    </th>
                                    <th class="col-auto">student</th>
                                    <th class="col-auto">Teacher</th>
                                    <th class="col-auto">Subject</th>
                                    <th class="col-auto">Subject Percentage</th>
                                    <th class="col-auto">General Percentage</th>
                                    <th class="col-auto">Date</th>
                                    <th class="col-auto">Share with Parent</th>
                                    <th>{{trans('columns.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($assessments as $assessment)
                                    <tr>
                                        <td>
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="checked" class="custom-control-input checkbox" data-id="{{ $assessment->id }}" id="i_{{ $assessment->id }}">
                                                <label class="custom-control-label" for="i_{{ $assessment->id }}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->kid? $assessment->kid->name : '' }}</p>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->teacher? $assessment->teacher->name : '' }}</p>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->subject? $assessment->subject->name : '' }}</p>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->subject_percentage }} %</p>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->generale_percentage }} %</p>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->date }}</p>
                                        </td>
                                        <td>
                                            <p class="mb-0">{{ $assessment->share_with_parent == true ? 'yes' : 'no' }}</p>
                                        </td>

                                        <td>
                                            <div class="actions">
                                                <a href="{{ route('assessments.details', $assessment->id) }}">
                                                    <img src="{{ asset('asset/assets/images/eye.png') }}" alt="">
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<style>
#month,#year {
        padding: 16px;
        border-radius: 12px;
        margin-left: 8px;
        color: #7A7A7A;
    }

    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
      background-image: url("{{asset('asset/assets/images/arrow-circle-right.png')}}");
        background-repeat: no-repeat;
        background-position: right center;
        padding-right: 20px;
    }

    #month,
    #year {
        padding: 3px 34px 3px 16px;
        border-radius: 12px;
    }
</style>
@section('script')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const checkboxes = document.querySelectorAll('.checkbox');
        const btnRemoveSelected = document.querySelector('.removeSelected');
        const btnCancelSelected = document.querySelector('.canceldSelected');
      	const btnSendToParent = document.querySelector('.sendToParent');
        const selectAllCheckbox = document.getElementById('selectAll');

        const toggleButtonsVisibility = () => {
            const selected = Array.from(checkboxes).some(checkbox => checkbox.checked);
            btnRemoveSelected.style.display = selected ? 'inline-block' : 'none';
            btnCancelSelected.style.display = selected ? 'inline-block' : 'none';
            btnSendToParent.style.display = selected ? 'inline-block' : 'none';
        };

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', toggleButtonsVisibility);
        });

        selectAllCheckbox.addEventListener('change', () => {
            checkboxes.forEach(checkbox => checkbox.checked = selectAllCheckbox.checked);
            toggleButtonsVisibility();
        });

        btnRemoveSelected.addEventListener('click', () => {
            const selectedIds = Array.from(document.querySelectorAll('.checkbox:checked'))
                .map(checkbox => checkbox.dataset.id);

            if (selectedIds.length === 0) {
                alert('No assessments selected.');
                return;
            }

            if (!confirm('Are you sure you want to delete the selected assessments?')) {
                return;
            }

            fetch("{{ route('assessments.bulkDelete') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ ids: selectedIds }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Selected assessments deleted successfully.');
                    location.reload();
                } else {
                    alert('An error occurred while deleting assessments.');
                }
            })
            .catch(error => console.error('Error:', error));
        });

        btnCancelSelected.addEventListener('click', () => {
            const selectedIds = Array.from(document.querySelectorAll('.checkbox:checked'))
                .map(checkbox => checkbox.dataset.id);

            if (selectedIds.length === 0) {
                alert('No assessments selected.');
                return;
            }

            fetch("{{ route('assessments.bulkCancel') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ ids: selectedIds }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Sharing canceled for selected assessments.');
                    location.reload();
                } else {
                    alert('An error occurred while canceling sharing.');
                }
            })
            .catch(error => console.error('Error:', error));
        });
        btnSendToParent.addEventListener('click', () => {
          const selectedIds = Array.from(document.querySelectorAll('.checkbox:checked'))
              .map(checkbox => checkbox.dataset.id);

          if (selectedIds.length === 0) {
              alert('No assessments selected.');
              return;
          }

          fetch("{{ route('assessments.bulkSendToParent') }}", {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
              },
              body: JSON.stringify({ ids: selectedIds }),
          })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      alert('Selected assessments sent to parents successfully.');
                      location.reload();
                  } else {
                      alert('An error occurred while sending to parents.');
                  }
              })
              .catch(error => console.error('Error:', error));
      });
    });
</script>
@endsection
