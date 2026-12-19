@props(['username' => ''])
<div class="row">
    <div class="col-sm-12">
        <div class="card widget-hover overflow-hidden">
            <div class="card-body pt-0 count-student">
                <div class="school-wrapper">
                    <div class="school-header">
                        <x-form.text name='referal' value="{{ url('/') }}?r={{ $username }}">Link Referal</x-form.text>
                        
                        <button class='btn btn-primary mt-1' onclick="copyRef()">Copy</button>

                        <div class="common-flex">
                            <div class="social-media" data-intro="This is your social details">
                                <ul class="list-inline">
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Facebook">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url('?r=' . $username) }}" target="_blank">
                                            <i class="fa-brands fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Linkedin">
                                        <a href="https://www.linkedin.com/shareArticle?url={{ url('?r=' . $username) }}&title=LPSE%20Indonesia&summary=Satu%20Data%20LPSE%20dari%20seluruh%20Indonesia&source={{ url('/') }}" target="_blank">
                                            <i class="fa-brands fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="X (Twitter)">
                                        <a href="https://twitter.com/share?url={{ url('?r=' . $username) }}&text=Satu%20Data%20LPSE%20dari%20seluruh%20Indonesia&via=lpseindonesia" target="_blank">
                                            <i class="fa-brands fa-x-twitter"></i>
                                        </a>
                                    </li>
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="RSS">
                                        <a href="https://rss.app/" target="_blank">
                                            <i class="fa-solid fa-share-nodes"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyRef(){
    var copytext = document.getElementById("referal");;
    copytext.select();
    navigator.clipboard.writeText(copytext.value);
    alert('Link Referal sudah dicopy ke clipboard');
}

</script>