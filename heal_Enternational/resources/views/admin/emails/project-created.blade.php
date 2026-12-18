<h2>Hi {{ $project->client->name ?? 'Client' }},</h2>

<p>Your new project has been created successfully.</p>

<p><b>Project Name:</b> {{ $project->project_name }}</p>
<p><b>Project Type:</b> {{ $project->project_type }}</p>

<p>We will keep you updated.</p>