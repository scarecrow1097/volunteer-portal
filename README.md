## VPS Deployment

Provider: iximiuz Labs (Free Plan)

Git and Docker are preinstalled. If missing, install Git and follow the [Docker installation guide](https://docs.docker.com/engine/install/ubuntu/).

```bash
sudo apt install git
```

```bash
git clone https://github.com/scarecrow1097/volunteer-portal.git
cd volunteer-portal
docker build -t volunteer-portal:1.0 .
docker run -d --name volunteer-portal -p 8000:8000 volunteer-portal:1.0
docker ps
```

Expose port 8000 through iximiuz Labs.

### Production URL

https://6b2be36cb3f39bad78bfc9c7-323207.node-eu-10a1.iximiuz.com

The URL expires when the playground session ends.