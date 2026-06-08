  <style>
      table thead th {
          text-align: left !important;
      }
  </style>
  <table class="table table-bordered align-middle">

      <thead>

          <tr>
              <th>S.No</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>District</th>

          </tr>

      </thead>

      <tbody>

          @forelse($group->contactsitem as $key => $contact)
              <tr>

                  <td>{{ $key + 1 }}</td>

                  <td>
                      <strong>{{ $contact->contact->first_name }}</strong>
                      <strong>{{ $contact->contact->last_name }}</strong>
                  </td>

                  <td>{{ $contact->contact->phone }}</td>

                  <td>{{ $contact->contact->email }}</td>

                  <td>{{ $contact->contact->district }}</td>



              </tr>

          @empty

              <tr>

                  <td colspan="6" class="text-center">
                      No Contacts Found
                  </td>

              </tr>
          @endforelse

      </tbody>

  </table>
