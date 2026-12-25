<h2>{{ $job->title}}</h2>
<div>
    Your job has been posted successfully. You will receive an email notification once it is approved.
</div>
<p>
    <a href="{{ url('/jobs/' . $job->id ) }}">View your job listing</a>
</p>