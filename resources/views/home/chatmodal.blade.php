<!-- Chat Modal -->
<div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="chatModalLabel">Chat with Admin</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row justify-content-center">
          <!-- Admin List -->
          <div class="col-lg-6 mb-4">
            <div class="card shadow">
              <div class="card-body">
                <h3>Available Admins</h3>
                <ul class="list-group" id="adminList">
                  @foreach ($admins as $admin)
                    <li class="list-group-item admin-item d-flex align-items-center" data-id="{{ $admin->id }}" style="cursor: pointer;">
                      @if ($admin->picture)
                        <img src="{{ asset('storage/' . $admin->picture) }}" class="rounded-circle me-3" width="45" height="45">
                      @else
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; font-size: 24px;">
                          <i class="bi bi-person-fill"></i>
                        </div>
                      @endif
                      <div>
                        <strong>{{ $admin->name }}</strong><br>
                        <small class="text-muted">{{ $admin->email }}</small>
                      </div>
                    </li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>

          <!-- Chat Box -->
          <div class="col-lg-6 mb-4">
            <div class="card shadow">
              <div class="card-body d-flex flex-column" style="height: 500px;">
                <h3>Chat</h3>
                <div id="chatMessages" class="flex-grow-1 overflow-auto mb-3" style="max-height: 350px;">
                  <p class="text-muted">Select an admin to start chatting.</p>
                </div>
                <form id="chatForm">
                  @csrf
                  <input type="hidden" id="receiver_id" name="receiver_id">
                  <div class="input-group">
                    <input type="text" id="message" name="message" class="form-control" placeholder="Type your message..." autocomplete="off">
                    <button type="submit" class="btn btn-primary">Send</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>